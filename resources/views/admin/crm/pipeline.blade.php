@extends('layouts.app')
@section('title', 'Pipeline Dashboard')

@section('content')
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">

        <div class="container-fluid main-dash">

    {{-- Top Stats --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h6>Total Deals</h6>
                <h3>{{ $totalDeals }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h6>Revenue (Won)</h6>
                <h3>₹{{ number_format($totalRevenueWon,2) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h6>Total Tasks</h6>
                <h3>{{ $totalTasks }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h6>Completed Tasks</h6>
                <h3>{{ $completedTasks }}</h3>
            </div>
        </div>
    </div>

    {{-- Tabs for Deals & Tasks --}}
    <ul class="nav nav-tabs mb-3" id="pipelineTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#dealsTab">Deals</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tasksTab">Tasks</a>
        </li>
    </ul>

    <div class="tab-content">
        {{-- DEALS PIPELINE --}}
        <div class="tab-pane fade show active" id="dealsTab">
            <div class="mb-3">
                <label class="form-label fw-bold">Deals View:</label>
                <select class="form-select w-auto d-inline-block pipeline-view" data-target="deals">
                    <option value="table">📋 Table</option>
                    <option value="graph">📊 Graph</option>
                    <option value="kanban">🗂️ Kanban</option>
                </select>
            </div>

            {{-- Table --}}
            <div id="deals-tableView">
                <table class="table table-striped">
                    <thead><tr><th>Stage</th><th>Revenue</th></tr></thead>
                    <tbody>
                    @foreach($leadStages as $stage)
                        <tr>
                            <td>{{ $stage->name }}</td>
                            <td>₹{{ number_format($dealsByStage[$stage->id] ?? 0,2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Graph --}}
            <div id="deals-graphView" class="d-none">
                <canvas id="dealsChart" height="120"></canvas>
            </div>

            {{-- Kanban --}}
            <div id="deals-kanbanView" class="d-none d-flex overflow-auto" style="gap:15px;">
                @foreach($leadStages as $stage)
                <div class="card flex-shrink-0" style="min-width:250px;">
                    <div class="card-header bg-primary text-white">{{ $stage->name }}</div>
                    <div class="card-body">
                        <h6>Revenue: ₹{{ number_format($dealsByStage[$stage->id] ?? 0,2) }}</h6>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- TASKS PIPELINE --}}
        <div class="tab-pane fade" id="tasksTab">
            <div class="mb-3">
                <label class="form-label fw-bold">Tasks View:</label>
                <select class="form-select w-auto d-inline-block pipeline-view" data-target="tasks">
                    <option value="table">📋 Table</option>
                    <option value="graph">📊 Graph</option>
                    <option value="kanban">🗂️ Kanban</option>
                </select>
            </div>

            {{-- Table --}}
            <div id="tasks-tableView">
                <table class="table table-striped">
                    <thead><tr><th>Stage</th><th>Tasks</th></tr></thead>
                    <tbody>
                    @foreach($taskStages as $stage)
                        <tr>
                            <td>{{ $stage->name }}</td>
                            <td>{{ $tasksByStage[$stage->id] ?? 0 }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Graph --}}
            <div id="tasks-graphView" class="d-none">
                <canvas id="tasksChart" height="120"></canvas>
            </div>

            {{-- Kanban --}}
            <div id="tasks-kanbanView" class="d-none d-flex overflow-auto" style="gap:15px;">
                @foreach($taskStages as $stage)
                <div class="card flex-shrink-0" style="min-width:250px;">
                    <div class="card-header bg-success text-white">{{ $stage->name }}</div>
                    <div class="card-body">
                        <h6>Tasks: {{ $tasksByStage[$stage->id] ?? 0 }}</h6>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Switch views dynamically
document.querySelectorAll('.pipeline-view').forEach(select => {
    select.addEventListener('change', function () {
        let target = this.dataset.target;
        ['table','graph','kanban'].forEach(v => {
            document.getElementById(target+'-'+v+'View').classList.add('d-none');
        });
        document.getElementById(target+'-'+this.value+'View').classList.remove('d-none');
    });
});

// Deals Chart (Revenue by Stage)
new Chart(document.getElementById('dealsChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($leadStages->pluck('name')) !!},
        datasets: [{
            label: 'Revenue by Stage',
            data: {!! json_encode($leadStages->map(fn($s) => $dealsByStage[$s->id] ?? 0)) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }]
    },
    options: {
        scales: {
            y: {
                ticks: {
                    stepSize: 10000, // step of 1000
                    callback: function(value) {
                        return '₹' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Tasks Chart (Tasks by Stage)
new Chart(document.getElementById('tasksChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($taskStages->pluck('name')) !!},
        datasets: [{
            label: 'Tasks by Stage',
            data: {!! json_encode($taskStages->map(fn($s) => $tasksByStage[$s->id] ?? 0)) !!},
            backgroundColor: 'rgba(75, 192, 192, 0.6)'
        }]
    },
    options: {
        scales: {
            y: {
                ticks: {
                    stepSize: 100, // step of 100
                    callback: function(value) {
                        return value;
                    }
                }
            }
        }
    }
});

// Tasks Pie Chart (Completed vs Pending)
new Chart(document.getElementById('tasksPieChart'), {
    type: 'doughnut',
    data: {
        labels: ['Completed Tasks', 'Pending Tasks'],
        datasets: [{
            data: [{{ $completedTasks }}, {{ $totalTasks - $completedTasks }}],
            backgroundColor: ['#4caf50', '#f44336']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endpush
