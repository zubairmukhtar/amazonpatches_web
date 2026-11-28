<!DOCTYPE html>
<html>

<head>
    <title>Order Confirmation</title>
</head>

<body>
    <h1>Order Confirmation</h1>
    <p>Dear {{ $data['name'] }},</p>
    <p>Thank you for your order! Here are the details:</p>
    <ul>
        <li>Width: {{ $data['width'] }}</li>
        <li>Height: {{ $data['height'] }}</li>
        <li>Embroidered: {{ $data['embroidered'] }}</li>
        <li>Quantity: {{ $data['quantity'] }}</li>
        <li>Budget: {{ $data['budget'] }}</li>
    </ul>
    <p>Instructions: {{ $data['instruction'] }}</p>
    <p>We will process your order soon!</p>
</body>
</html>
