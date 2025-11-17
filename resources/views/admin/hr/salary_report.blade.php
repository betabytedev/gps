@extends('layouts.app')

@section('content')
<style>
    div.dt-container .dt-paging .dt-paging-button.current,
    div.dt-container .dt-paging .dt-paging-button.current:hover {
        color: #fff !important;
        background: #132A56 !important;
        font-weight: 700 !important;
    }
</style>

<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
            <div class="container">
                <h2 class="Add-heding">Employee Monthly Report</h2>

                {{-- <!-- Month & Year Filter Form -->
                <form method="GET" action="{{ route('salary.report') }}" class="mb-3 row g-2 align-items-end">
                    <div class="col-auto">
                        <label for="month" class="form-label">Month</label>
                        <select name="month" id="month" class="form-select">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ (request('month', now()->month) == $m) ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-auto">
                        <label for="year" class="form-label">Year</label>
                        <select name="year" id="year" class="form-select">
                            @foreach(range(date('Y') - 5, date('Y') + 1) as $y)
                                <option value="{{ $y }}" {{ (request('year', now()->year) == $y) ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </form> --}}

                <!-- Employee Table -->
                <table class="display" id="myTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Leave</th>
                            <th>Half Day</th>
                            <th>Basic Salary</th>
                            <th>Allowance</th>
                            <th>Deductions</th>
                            <th><strong>Net Salary</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $emp['name'] }}</td>
                                <td>{{ $emp['code'] }}</td>
                                <td>{{ $emp['present_days'] }}</td>
                                <td>{{ $emp['absent_days'] }}</td>
                                <td>{{ $emp['leave_days'] }}</td>
                                <td>{{ $emp['half_days'] }}</td>
                                <td>{{ number_format($emp['basic_salary'], 2) }}</td>
                                <td>{{ number_format($emp['allowance'], 2) }}</td>
                                <td>{{ number_format($emp['deductions'], 2) }}</td>
                                <td><strong>{{ number_format($emp['net_salary'], 2) }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center">No data available for this month.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        {{-- </div>
    </main>
</div> --}}
@endsection
