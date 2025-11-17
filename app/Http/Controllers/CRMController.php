<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\CRMCard;
use App\Models\CRMStage;
use App\Models\Lead;
use App\Models\EmailTemplate;
use App\Models\LeadEmailLog;
use App\Models\CRMAccount;
use App\Models\CRMContact;
use App\Models\CRMDeal;
use App\Models\LeadStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Models\WhatsAppTemplate;


class CRMController extends Controller
{
    public function index()
    {
        $stages = CRMStage::with('cards.employee')->get();
        $employees = Employee::all();
        return view('admin.crm.main', compact('stages', 'employees'));
    }

    public function store(Request $request)
    {
        try {
            // Validate request
            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'nullable|string',
                'employee_id' => 'required|exists:employees,id',
                'tags'        => 'nullable|string',
                'file'        => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls,txt',
                'revenue'     => 'nullable|numeric',
                'deadline_date'     => 'required|date'
            ]);

            // File upload handling
            $filePath = null;
            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('crm_cards');
            }

            // Create record field by field
            $card = CrmCard::create([
                'title'       => $validated['title'],
                'description' => $validated['description'] ?? null,
                'employee_id' => $validated['employee_id'],
                'tags'        => $validated['tags'] ?? null,
                'file_path'   => $filePath,
                'revenue'     => $validated['revenue'] ?? null,
                'deadline_date'     => $validated['deadline_date'] ?? null,
                'stage_id'     => 1,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'CRM Card created successfully.',
                'card'    => $card->load('employee')
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while creating CRM Card.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            // Find card or fail
            $card = CrmCard::findOrFail($request->id);

            // Check if payload only has id and stage_id

            if ($request->has('stage_id') && $request->keys() === ['_token','id', 'stage_id']) {
                // Validate only stage_id
                $validated = $request->validate([
                    'stage_id' => 'required|exists:crm_stages,id',
                ]);

                $card->update([
                    'stage_id' => $validated['stage_id'],
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Stage updated successfully.',
                    'card'    => $card->load('employee')
                ], 200);
            }

            // Otherwise full update
            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'nullable|string',
                'employee_id' => 'required|exists:employees,id',
                'stage_id'    => 'required|exists:crm_stages,id',
                'tags'        => 'nullable|string',
                'file'        => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls,txt',
                'revenue'     => 'nullable|numeric',
                'deadline_date'     => 'required|date'
            ]);

            // Handle file upload
            $filePath = $card->file_path; // keep old file if not replaced
            if ($request->hasFile('file')) {
                if ($filePath) {
                    Storage::delete($filePath); // delete old file
                }
                $filePath = $request->file('file')->store('crm_cards', 'public');
            }

            // Update record explicitly
            $card->update([
                'title'       => $validated['title'],
                'description' => $validated['description'] ?? null,
                'employee_id' => $validated['employee_id'],
                'stage_id'    => $validated['stage_id'],
                'tags'        => $validated['tags'] ?? null,
                'file_path'   => $filePath,
                'revenue'     => $validated['revenue'] ?? null,
                'deadline_date' => $validated['deadline_date'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'CRM Card updated successfully.',
                'card'    => $card->load('employee')
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating CRM Card.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function delete(Request $request)
    {
        try {
            // Validate ID
            $request->validate([
                'id' => 'required|exists:crm_cards,id'
            ]);

            // Find card
            $card = CrmCard::findOrFail($request->id);

            // Delete file if exists
            if ($card->file_path) {
                Storage::delete($card->file_path);
            }

            // Delete card
            $card->delete();

            return response()->json([
                'success' => true,
                'message' => 'CRM Card deleted successfully.'
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while deleting CRM Card.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function lead()
    {
        $employees = Employee::all();
        $stages = LeadStage::all();
        $leads = Lead::with(['employee', 'stage'])->orderByDesc('id')->get();
        $templates = EmailTemplate::where('is_active', true)->orderBy('name')->get();
        return view('admin.crm.lead', compact('employees', 'stages', 'leads','templates'));
    }

    public function leadStore(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'phone'          => 'nullable|string|max:50',
            'company'        => 'nullable|string|max:255',
            'employee_id'    => 'nullable|exists:employees,id',
            'stage_id'       => 'nullable|exists:lead_stages,id',
            'source'         => 'nullable|string|max:100',
            'expected_value' => 'nullable|numeric',
            'follow_up_on'   => 'nullable|date',
            'notes'          => 'nullable|string',
        ]);

        $lead = Lead::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Lead created successfully.',
            'lead'    => $lead->load(['employee','stage'])
        ], 201);
    }

    public function leadUpdate(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:leads,id',
        ]);

        $lead = Lead::findOrFail($request->id);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'phone'          => 'nullable|string|max:50',
            'company'        => 'nullable|string|max:255',
            'employee_id'    => 'nullable|exists:employees,id',
            'stage_id'       => 'nullable|exists:lead_stages,id',
            'source'         => 'nullable|string|max:100',
            'expected_value' => 'nullable|numeric',
            'follow_up_on'   => 'nullable|date',
            'notes'          => 'nullable|string',
        ]);

        $lead->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Lead updated successfully.',
            'lead'    => $lead->load(['employee','stage'])
        ], 200);
    }

    public function leadDelete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:leads,id',
        ]);

            $lead = Lead::findOrFail($request->id);
            $lead->delete();

            return response()->json([
                'success' => true,
                'message' => 'Lead deleted successfully.'
            ], 200);
    }

    // Email Templates
    public function templates()
    {
        $templates = EmailTemplate::orderByDesc('id')->get();
        return view('admin.crm.templates', compact('templates'));
    }

    // Convert Lead -> Account, Contact, optional Deal
    public function convertLead(Request $request)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'create_deal' => 'nullable|boolean',
            'deal_name' => 'nullable|string|max:255',
            'deal_amount' => 'nullable|numeric',
            'close_date' => 'nullable|date',
        ]);

        $lead = Lead::findOrFail($validated['lead_id']);

        // Create or find Account by company name
        $account = null;
        if ($lead->company) {
            $account = CRMAccount::firstOrCreate(
                ['name' => $lead->company],
                ['owner_id' => $lead->employee_id]
            );
        } else {
            $account = CRMAccount::create([
                'name' => $lead->name . ' Account',
                'owner_id' => $lead->employee_id,
            ]);
        }

        // Create Contact
        $contact = CRMContact::create([
            'account_id' => $account->id,
            'first_name' => '',
            'last_name'  => $lead->name,
            'email'      => $lead->email,
            'phone'      => $lead->phone,
            'owner_id'   => $lead->employee_id,
        ]);

        $deal = null;
        if ($request->boolean('create_deal')) {
            $deal = CRMDeal::create([
                'account_id' => $account->id,
                'contact_id' => $contact->id,
                'name'       => $validated['deal_name'] ?? ($lead->company ? ($lead->company.' Deal') : ($lead->name.' Deal')),
                'stage_id'   => $lead->stage_id,
                'amount'     => $validated['deal_amount'] ?? $lead->expected_value,
                'close_date' => $validated['close_date'] ?? null,
                'owner_id'   => $lead->employee_id,
            ]);
        }

        // Mark lead converted
        $lead->update([
            'converted_at' => now(),
            'converted_by' => auth()->id() ?? null,
            'converted_account_id' => $account->id,
            'converted_contact_id' => $contact->id,
            'converted_deal_id' => $deal?->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lead converted successfully.',
            'account_id' => $account->id,
            'contact_id' => $contact->id,
            'deal_id' => $deal?->id,
        ]);
    }

    public function templateStore(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body'    => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $template = EmailTemplate::create($validated);

        return response()->json(['success' => true, 'template' => $template], 201);
    }

    public function templateUpdate(Request $request)
    {
        $request->validate(['id' => 'required|exists:email_templates,id']);
        $template = EmailTemplate::findOrFail($request->id);

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body'    => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $template->update($validated);

        return response()->json(['success' => true, 'template' => $template], 200);
    }

    public function templateDelete(Request $request)
    {
        $request->validate(['id' => 'required|exists:email_templates,id']);
        EmailTemplate::where('id', $request->id)->delete();
        return response()->json(['success' => true], 200);
    }

    // Send Email to Lead
    public function sendEmailToLead(Request $request)
    {
        $validated = $request->validate([
            'lead_id'          => 'required|exists:leads,id',
            'email_template_id'=> 'required|exists:email_templates,id',
        ]);

        $lead = Lead::findOrFail($validated['lead_id']);
        $template = EmailTemplate::findOrFail($validated['email_template_id']);

        $toEmail = $lead->email;
        if (!$toEmail) {
            return response()->json(['success' => false, 'message' => 'Lead has no email.'], 422);
        }

        // Simple placeholder replacement
        $replacements = [
            '{{name}}' => $lead->name,
            '{{company}}' => $lead->company ?? '',
        ];
        $subject = strtr($template->subject, $replacements);
        $body    = strtr($template->body, $replacements);

        $status = 'queued';
            $error  = null;

            try {
                $fromAddress = env('MAIL_FROM_ADDRESS');
                $fromName    = env('MAIL_FROM_NAME', config('app.name'));

                $mailer = app()->environment('local') ? 'log' : null; // use log mailer on localhost

                $sendCallback = function ($message) use ($toEmail, $subject, $fromAddress, $fromName) {
                    if ($fromAddress) {
                        $message->from($fromAddress, $fromName);
                    }
                    $message->to($toEmail)->subject($subject);
                };

                if ($mailer) {
                    Mail::mailer($mailer)->raw($body, $sendCallback);
                } else {
                    Mail::raw($body, $sendCallback);
                }

                $status = 'sent';
            } catch (\Throwable $e) {
                $status = 'failed';
                $error = $e->getMessage();
            }

        LeadEmailLog::create([
            'lead_id' => $lead->id,
            'email_template_id' => $template->id,
            'to_email' => $toEmail,
            'status' => $status,
            'error' => $error,
            'sent_at' => now(),
        ]);

        return response()->json(['success' => $status === 'sent', 'status' => $status, 'message' => $status === 'sent' ? 'Email sent' : ($error ?? 'Email failed')]);
    }

    // Pipeline Dashboard
    public function pipeline()
    {
        // --- LEAD PIPELINE ---
        $totalLeads = Lead::count();
        $wonStageIds = LeadStage::whereIn('name', ['Won', 'Converted', 'Sale'])
        ->pluck('id');

    // Total revenue from won deals
        $totalRevenueWon = CrmDeal::whereIn('stage_id', $wonStageIds)
            ->sum('amount');
       $tasksByStage = CRMCard::select('stage_id', DB::raw('COUNT(*) as total'))
        ->groupBy('stage_id')
        ->pluck('total', 'stage_id');
        $leadStages = LeadStage::orderBy('order')->get(); // optional if you have lead stages
        $leadsByStage = Lead::all()->groupBy('stage_id');
        $dealsByStage = CrmDeal::select('stage_id', DB::raw('SUM(amount) as revenue'))
        ->groupBy('stage_id')
        ->pluck('revenue', 'stage_id');

        // --- TASK PIPELINE ---
        $taskStages = CRMStage::orderBy('order')->get();
        $tasks = CRMCard::all()->groupBy('stage_id');
        $taskcompletedids = CRMStage::pluck('id');
        $totalTasks = CRMCard::count();
        $totalDeals = CrmDeal::count();

        $completedTasks = CRMCard::whereIn('stage_id', $taskcompletedids)->count();
        // dd('yessss');
        return view('admin.crm.pipeline', compact(
            'totalLeads', 'tasksByStage', 'dealsByStage','totalRevenueWon','totalDeals', 'leadStages', 'leadsByStage',
            'taskStages', 'tasks', 'totalTasks', 'completedTasks'
        ));
    }




   // Simple listings for Accounts, Contacts, Deals
   public function accounts()
   {
       $accounts = CRMAccount::withCount(['contacts','deals'])->orderByDesc('id')->get();
       return view('admin.crm.accounts', compact('accounts'));
   }

   public function contacts()
   {
       $contacts = CRMContact::with(['account'])->orderByDesc('id')->get();
       return view('admin.crm.contacts', compact('contacts'));
   }

   public function deals()
   {
       $deals = CRMDeal::with(['account','contact','stage'])->orderByDesc('id')->get();

       return view('admin.crm.deals', compact('deals'));
   }
   public function updatedeals(Request $request, $id)
{
    $deal = CRMDeal::findOrFail($id);
    $deal->update($request->only(['name', 'amount', 'close_date', 'description']));

    return redirect()->back()->with('success', 'Deal updated successfully!');
}

    public function whatsappTemplates()
    {
        $templates = WhatsAppTemplate::orderByDesc('id')->get();
        return view('admin.crm.whatsapp_templates', compact('templates'));
    }

    public function whatsappTemplateStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'body' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $template = WhatsAppTemplate::create($validated);

        return response()->json(['success' => true, 'template' => $template], 201);
    }

    public function whatsappTemplateUpdate(Request $request)
    {
        $request->validate(['id' => 'required|exists:whatsapp_templates,id']);
        $template = WhatsAppTemplate::findOrFail($request->id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'body' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $template->update($validated);

        return response()->json(['success' => true, 'template' => $template], 200);
    }

    public function whatsappTemplateDelete(Request $request)
    {
        $request->validate(['id' => 'required|exists:whatsapp_templates,id']);
        WhatsAppTemplate::where('id', $request->id)->delete();
        return response()->json(['success' => true], 200);
    }


}
