<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>This is Master Data Event</h1>
    <form action="{{ route('event-create') }}" method="POST">
        @csrf
        <label>Nama Event :</label><br>
        <input name="event_name" type="text" id="event_name"><br>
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
    @foreach ($events as $event)
        <table>
            <tr>
                <th>{{ $event->event_name }}</th>
            </tr>
            <tr>
                <td>{{ $event->event_date }}</td>
            </tr>
            <tr>
                <td>{{ $event->event_time }}</td>
            </tr>
        </table>
    @endforeach
</body>

</html>
