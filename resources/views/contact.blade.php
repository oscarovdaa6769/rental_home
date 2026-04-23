<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
</head>
<body>

    <!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
</head>
<body>

    @if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
    <a href="/contact">Send another message</a>
@else
    <form action="/contact" method="POST">
        @csrf
        <label>Name:</label><br>
        <input type="text" name="name"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"><br><br>

        <label>Message:</label><br>
        <textarea name="message"></textarea><br><br>

        <button type="submit">Submit</button>
    </form>
@endif
</body>
</html>

</body>
</html>