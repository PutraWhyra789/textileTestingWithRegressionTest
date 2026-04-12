<!DOCTYPE html>
<html>
<head>
    <title>Tech Pack - {{ $techPack->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .warning { background: #fff3cd; padding: 15px; border: 1px solid #ffeeba; margin-bottom: 20px; }
        .section { margin-bottom: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h1>{{ $techPack->title }}</h1>
    <p><strong>Status:</strong> {{ $techPack->status }}</p>

    @if($warning)
        <div class="warning">{{ $warning }}</div>
    @endif

    <div class="section">
        <h2>Design</h2>
        @if($techPack->design)
            <p>{{ $techPack->design->description }}</p>
            @if($techPack->design->file_url)
                <p><a href="{{ $techPack->design->file_url }}">View File</a></p>
            @endif
        @else
            <p>No design details available.</p>
        @endif
    </div>

    <div class="section">
        <h2>Measurements</h2>
        @if($techPack->measurements->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Size</th>
                        <th>Chest</th>
                        <th>Waist</th>
                        <th>Hip</th>
                        <th>Unit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($techPack->measurements as $measurement)
                        <tr>
                            <td>{{ $measurement->size_label }}</td>
                            <td>{{ $measurement->chest ?? '-' }}</td>
                            <td>{{ $measurement->waist ?? '-' }}</td>
                            <td>{{ $measurement->hip ?? '-' }}</td>
                            <td>{{ $measurement->unit }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No measurements available.</p>
        @endif
    </div>

    <div class="section">
        <h2>Bill of Materials (BOM)</h2>
        @if($techPack->bomItems->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Item Code</th>
                        <th>Material Name</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($techPack->bomItems as $bomItem)
                        <tr>
                            <td>{{ $bomItem->item_code }}</td>
                            <td>{{ $bomItem->material_name }}</td>
                            <td>{{ $bomItem->quantity }}</td>
                            <td>{{ $bomItem->unit }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No BOM items available.</p>
        @endif
    </div>
</body>
</html>