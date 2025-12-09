<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
        .logo { width: 80px; height: 80px; object-fit: cover; }
    </style>
</head>
<body>
    <div class="header">
        <h1>DATA KLUB - FOOTBALL PRESS</h1>
        <p>Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
        <hr>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Logo</th>
                <th>Nama Klub</th>
                <th>Negara</th>
                <th>Liga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($klubs as $index => $klub)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    @if(file_exists(public_path('CLUB/' . $klub->logo)))
                        <img src="{{ public_path('CLUB/' . $klub->logo) }}" class="logo">
                    @else
                        <span>No Image</span>
                    @endif
                </td>
                <td>{{ $klub->nama_klub }}</td>
                <td>{{ $klub->negara }}</td>
                <td>{{ $klub->liga }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <hr>
        <p>Football Press Admin System &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>