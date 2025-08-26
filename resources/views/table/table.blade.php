<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataTable</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>

    <!-- Custom PNG Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('iconoftable.png') }}">
</head>

<body>
    <div class="flex justify-center">
        <table>
            <thead>
                <tr>
                    <th class="border px-2">Sr No.</th>
                    <th class="border px-2">Er No.</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr>
                    <td class="border px-2 text-center">{{ $row['sr_no'] }}</td>
                    <td class="border px-2">{{ $row['er_no'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
