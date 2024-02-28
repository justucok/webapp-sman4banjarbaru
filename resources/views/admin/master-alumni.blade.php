<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>This is Master Data Alumni</h1>
    <form action="{{ route('alumni.create') }}" method="POST">
        @csrf
        <label>Nama :</label><br>
        <input name="name" type="text" id="event_name"><br>
        <label>Tempat:</label><br>
        <input name="location" type="text" id="location"><br>
        <label>Keterangan:</label><br>
        <input name="note" type="text" id="note"><br>
        <label>Tanggal:</label><br>
        <input name="event_date" type="date" id="event_date"><br>
        <label>Jam:</label><br>
        <input name="event_time" type="time" id="event_time">
        <button type="submit">Submit</button>
    </form>
    @foreach ($alumnis as $alumni)
    <table>
        <tr>
            <th>{{ $alumni->name }}</th>
        </tr>
        <tr>
            <td>{{ $alumni->birth }}</td>
        </tr>
        <tr>
            <td>{{ $alumni->phone }}</td>
        </tr>
    </table>
    @endforeach
</body>

</html>
