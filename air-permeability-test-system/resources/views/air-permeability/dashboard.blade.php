<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Permeability Test System</title>
    <style>
        :root {
            --bg-0: #f6f4ef;
            --bg-1: #ece8de;
            --ink-0: #1f2a2d;
            --ink-1: #3e4b4f;
            --line: #d2ccc2;
            --card: #fffdf8;
            --accent: #1f6b6a;
            --accent-soft: #dceeed;
            --warn: #a76f13;
            --pass: #1f7a49;
            --fail: #9c2f2f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: var(--ink-0);
            font-family: "Segoe UI", Tahoma, sans-serif;
            background:
                radial-gradient(circle at 10% 0%, #fefcf6 0%, transparent 45%),
                radial-gradient(circle at 90% 10%, #e8f3ef 0%, transparent 42%),
                linear-gradient(170deg, var(--bg-0), var(--bg-1));
            min-height: 100vh;
        }

        .shell {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 16px 40px;
        }

        .headline {
            margin-bottom: 20px;
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(3px);
        }

        .headline h1 {
            margin: 0 0 8px;
            font-size: clamp(1.5rem, 3.4vw, 2.2rem);
            letter-spacing: 0.2px;
        }

        .headline p {
            margin: 0;
            color: var(--ink-1);
        }

        .status {
            margin: 0 0 16px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #b7ddd9;
            background: #ecf9f7;
        }

        .errors {
            margin: 0 0 16px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e6b9b9;
            background: #fff4f4;
        }

        .errors ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 14px;
        }

        .panel {
            grid-column: span 12;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--card);
            padding: 14px;
            box-shadow: 0 8px 20px rgba(31, 42, 45, 0.04);
            animation: fade-up 320ms ease;
        }

        .panel h2 {
            margin: 0 0 12px;
            font-size: 1.05rem;
        }

        .panel h3 {
            margin: 16px 0 8px;
            color: var(--ink-1);
            font-size: 0.95rem;
        }

        .meta {
            color: var(--ink-1);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .stack {
            display: grid;
            gap: 8px;
        }

        .row {
            display: grid;
            gap: 8px;
            grid-template-columns: repeat(2, 1fr);
        }

        label {
            display: grid;
            gap: 4px;
            font-size: 0.86rem;
            color: var(--ink-1);
        }

        input,
        select,
        button,
        textarea {
            font: inherit;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #cfc8bc;
            border-radius: 8px;
            padding: 9px 10px;
            background: #fffefb;
        }

        button {
            border: none;
            border-radius: 8px;
            padding: 10px 12px;
            background: var(--accent);
            color: #fff;
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        button:hover {
            filter: brightness(1.04);
            transform: translateY(-1px);
        }

        button.secondary {
            background: #4d5d63;
        }

        button.warn {
            background: var(--warn);
        }

        button.danger {
            background: #9c2f2f;
        }

        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .stat-row {
            display: grid;
            gap: 10px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .stat {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px;
            background: #fff;
        }

        .stat-key {
            font-size: 0.78rem;
            color: var(--ink-1);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .stat-value {
            margin-top: 4px;
            font-size: 1.02rem;
            word-break: break-word;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge.pass {
            background: #ebf8f0;
            color: var(--pass);
            border: 1px solid #bee3cb;
        }

        .badge.fail {
            background: #fdeeee;
            color: var(--fail);
            border: 1px solid #f3bdbd;
        }

        .badge.neutral {
            background: #f4f6f8;
            color: #445a61;
            border: 1px solid #d6dfe3;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
            background: #fff;
        }

        th,
        td {
            padding: 9px 10px;
            text-align: left;
            border-bottom: 1px solid #ebe6dc;
            font-size: 0.88rem;
        }

        th {
            background: #f3f1ea;
            color: #334247;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            font-size: 0.76rem;
        }

        .clipboard {
            width: 100%;
            min-height: 130px;
            margin-top: 8px;
            resize: vertical;
        }

        .muted {
            color: var(--ink-1);
            font-size: 0.88rem;
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(4px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (min-width: 920px) {
            .panel-a {
                grid-column: span 4;
            }

            .panel-b {
                grid-column: span 8;
            }
        }

        @media (max-width: 620px) {
            .row,
            .stat-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="shell">
    <header class="headline">
        <h1>Air Permeability Test System</h1>
        <p>ISO 9237 workflow for parameter entry, AP calculation, classification, specification review, and export.</p>
    </header>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <strong>Validation error:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid">
        <section class="panel panel-a">
            <h2>Session Control</h2>

            @if ($users->isEmpty())
                <p class="muted">No users found. Run migrations and seed users first.</p>
            @else
                <form method="POST" action="{{ route('air-permeability.sessions.create') }}" class="stack">
                    @csrf
                    <label>
                        Create new session for user
                        <select name="user_id" required>
                            <option value="">Select user</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->user_id }}">{{ $user->full_name }} ({{ $user->role }})</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="submit">Create Session</button>
                </form>
            @endif

            <h3>Switch Active Session</h3>
            @if ($sessions->isEmpty())
                <p class="muted">No sessions available.</p>
            @else
                <form method="POST" action="{{ route('air-permeability.sessions.switch') }}" class="stack">
                    @csrf
                    <label>
                        Choose session
                        <select name="session_id" required>
                            <option value="">Select session</option>
                            @foreach ($sessions as $session)
                                <option value="{{ $session->session_id }}" @selected($currentSession?->session_id === $session->session_id)>
                                    {{ $session->session_id }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <button type="submit" class="secondary">Switch Session</button>
                </form>
            @endif

            <h3>Current Session</h3>
            <p class="meta">
                {{ $currentSession?->session_id ?? 'None selected' }}
            </p>
            <p class="muted">
                Started: {{ $currentSession?->started_at?->format('Y-m-d H:i:s') ?? '-' }}
            </p>
        </section>

        <section class="panel panel-b">
            <h2>Phase 1-2: Parameters and Calculation</h2>
            <form method="POST" action="{{ route('air-permeability.parameters.store') }}" class="stack">
                @csrf
                <div class="row">
                    <label>
                        Sample Name
                        <input type="text" name="sample_name" maxlength="150" required value="{{ old('sample_name') }}">
                    </label>
                    <label>
                        Airflow Unit
                        <select name="airflow_unit" required>
                            @foreach ($airflowUnits as $unit)
                                <option value="{{ $unit->value }}" @selected(old('airflow_unit', 'mm_per_s') === $unit->value)>
                                    {{ $unit->value }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="row">
                    <label>
                        Test Area (cm2)
                        <input type="number" step="0.0001" min="0.0001" name="test_area" value="{{ old('test_area', '20.00') }}" required>
                    </label>
                    <label>
                        Pressure (Pa)
                        <input type="number" step="0.0001" min="0.0001" name="pressure" value="{{ old('pressure', '100.00') }}" required>
                    </label>
                </div>
                <div class="row">
                    <label>
                        Airflow Rate
                        <input type="number" step="0.0001" min="0.0001" name="airflow_rate" value="{{ old('airflow_rate') }}" required>
                    </label>
                    <div></div>
                </div>
                <button type="submit" @disabled(! $currentSession)>Save Parameters</button>
            </form>

            <form method="POST" action="{{ route('air-permeability.calculate') }}" style="margin-top: 10px;">
                @csrf
                <button type="submit" class="warn" @disabled(! $currentSession)>Calculate AP</button>
            </form>

            @if ($latestParameter)
                <h3>Latest Parameter Snapshot</h3>
                <div class="stat-row">
                    <div class="stat"><div class="stat-key">Sample</div><div class="stat-value">{{ $latestParameter->sample_name }}</div></div>
                    <div class="stat"><div class="stat-key">Converted Airflow</div><div class="stat-value">{{ $latestParameter->airflow_converted_mls }} mL/s</div></div>
                </div>
            @endif
        </section>

        <section class="panel panel-a">
            <h2>Phase 4: Specification</h2>
            <form method="POST" action="{{ route('air-permeability.specifications.store') }}" class="stack">
                @csrf
                <label>
                    Lab Manager
                    <select name="set_by" required>
                        <option value="">Select manager</option>
                        @foreach ($users->where('role', 'lab_manager') as $manager)
                            <option value="{{ $manager->user_id }}" @selected(old('set_by') === $manager->user_id)>
                                {{ $manager->full_name }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Spec Min (optional)
                    <input type="number" step="0.01" min="0.01" name="spec_min" value="{{ old('spec_min') }}">
                </label>
                <label>
                    Spec Max (optional)
                    <input type="number" step="0.01" min="0.01" name="spec_max" value="{{ old('spec_max') }}">
                </label>
                <button type="submit" @disabled(! $currentSession || ! $latestResult)>Evaluate Specification</button>
            </form>
        </section>

        <section class="panel panel-b">
            <h2>Result Card</h2>
            @if (! $latestResult)
                <p class="muted">No calculated result yet.</p>
            @else
                <div class="stat-row">
                    <div class="stat"><div class="stat-key">AP Value</div><div class="stat-value">{{ $latestResult->ap_value_mms }} mm/s</div></div>
                    <div class="stat"><div class="stat-key">Classification</div><div class="stat-value">{{ $latestResult->classification?->label?->value ?? '-' }}</div></div>
                </div>

                <p class="meta" style="margin-top: 10px;">{{ $latestResult->formula_substitution }}</p>

                @php
                    $status = $latestResult->evaluation?->status?->value;
                    $badgeClass = $status === 'PASS' ? 'pass' : ($status === 'FAIL' ? 'fail' : 'neutral');
                @endphp
                <span class="badge {{ $badgeClass }}">
                    {{ $status ?? 'NO_TARGET_SPECIFICATION' }}
                </span>
            @endif
        </section>

        <section class="panel panel-b">
            <h2>Phase 5: Session History</h2>
            @if ($history->isEmpty())
                <p class="muted">No history records in this session.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Sample</th>
                            <th>AP (mm/s)</th>
                            <th>Class</th>
                            <th>Pressure</th>
                            <th>Status</th>
                            <th>Recorded At</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($history as $item)
                            <tr>
                                <td>{{ $item->sequence_no }}</td>
                                <td>{{ $item->result?->parameter?->sample_name }}</td>
                                <td>{{ $item->result?->ap_value_mms }}</td>
                                <td>{{ $item->result?->classification?->label?->value }}</td>
                                <td>{{ $item->result?->parameter?->pressure_pa }}</td>
                                <td>{{ $item->evaluation?->status?->value }}</td>
                                <td>{{ $item->recorded_at?->format('Y-m-d H:i:s') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <form method="POST" action="{{ route('air-permeability.history.clear') }}" style="margin-top: 12px;">
                @csrf
                @method('DELETE')
                <button type="submit" class="danger" @disabled(! $currentSession || $history->isEmpty())>
                    Delete All History (Current Session)
                </button>
            </form>
        </section>

        <section class="panel panel-a">
            <h2>Export Report</h2>
            <form method="POST" action="{{ route('air-permeability.export') }}" class="stack">
                @csrf
                <label>
                    Exported By
                    <select name="exported_by" required>
                        <option value="">Select user</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->user_id }}" @selected(old('exported_by', $currentSession?->user_id) === $user->user_id)>
                                {{ $user->full_name }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Export Format
                    <select name="export_format" required>
                        <option value="txt" @selected(old('export_format', 'txt') === 'txt')>txt</option>
                        <option value="csv" @selected(old('export_format') === 'csv')>csv</option>
                    </select>
                </label>
                <label>
                    Export Method
                    <select name="export_method" required>
                        <option value="download" @selected(old('export_method', 'download') === 'download')>download</option>
                        <option value="clipboard" @selected(old('export_method') === 'clipboard')>clipboard</option>
                    </select>
                </label>
                <button type="submit" @disabled(! $currentSession || $history->isEmpty())>Export</button>
            </form>

            @if (session('clipboard_content'))
                <h3>Clipboard Payload</h3>
                <textarea id="clipboardPayload" class="clipboard" readonly>{{ session('clipboard_content') }}</textarea>
                <button type="button" class="secondary" id="copyButton">Copy to Clipboard</button>
            @endif
        </section>
    </div>
</div>

@if (session('clipboard_content'))
    <script>
        document.getElementById('copyButton')?.addEventListener('click', async () => {
            const value = document.getElementById('clipboardPayload')?.value ?? '';
            if (!value) {
                return;
            }

            try {
                await navigator.clipboard.writeText(value);
                alert('Copied to clipboard.');
            } catch (_) {
                alert('Clipboard copy failed. Please copy manually.');
            }
        });
    </script>
@endif
</body>
</html>
