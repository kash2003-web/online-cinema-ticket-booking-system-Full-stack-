<!DOCTYPE html>
<html>
<head>
    <title>Movie Ticket</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .ticket { 
            width: 100%; 
            max-width: 600px; 
            margin: 0 auto; 
            border: 2px solid #000; 
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
        }
        .details { margin-bottom: 15px; }
        .qr-code { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>MOVIE TICKET</h1>
            <p>Booking Reference: {{ $booking['reference'] }}</p>
        </div>
        
        <div class="details">
            <h2>{{ $booking['movie'] }}</h2>
            <p><strong>Showtime:</strong> {{ $booking['showtime'] }}</p>
            <p><strong>Hall:</strong> {{ $booking['hall'] }}</p>
        </div>
        
        <div class="details">
            <h3>Seats Booked</h3>
            <p>Standard Seats: {{ $booking['standard_seats'] }} (Rs.200 each)</p>
            <p>VIP Seats: {{ $booking['vip_seats'] }} (Rs.350 each)</p>
        </div>
        
        <div class="details">
            <h3>Total Paid: Rs.{{ $booking['total_amount'] }}</h3>
        </div>
        
        <div class="qr-code">
            <!-- You can generate a QR code here if needed -->
            <p>Scan this ticket at the entrance</p>
        </div>
    </div>
</body>
</html>