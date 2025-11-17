<table class="table table-bordered table-striped align-middle text-center">
    <thead class="table-dark">
        <tr>
            <th>Employee</th>
            <th>Present</th>
            <th>Half Days</th>
            <th>Leave</th>
            <th>Absent</th>
            <th>Payable Days</th>
            <th>Basic Salary (₹)</th>
            <th>Allowance (₹)</th>
            <th>Deductions (₹)</th>
            <th>Net Salary (₹)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($salaryData as $data)
            <tr>
                <td class="text-start">{{ $data['employee']->name }}</td>
                <td>{{ $data['present_days'] }}</td>
                <td>{{ $data['halfday_days'] }}</td>
                <td>{{ $data['leave_days'] }}</td>
                <td>{{ $data['absent_days'] }}</td>
                <td><strong>{{ number_format($data['payable_days'], 1) }}</strong></td>
                <td>{{ number_format($data['basic_salary'], 2) }}</td>
                <td>{{ number_format($data['allowance'], 2) }}</td>
                <td>{{ number_format($data['deductions'], 2) }}</td>
                <td><strong>{{ number_format($data['net_salary'], 2) }}</strong></td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center text-muted">No salary records found for this month.</td>
            </tr>
        @endforelse
    </tbody>
</table>

