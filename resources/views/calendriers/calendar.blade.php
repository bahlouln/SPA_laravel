<!-- resources/views/calendar.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier des Rendez-vous</title>

    <!-- Lien vers FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.0.1/dist/fullcalendar.min.css" rel="stylesheet">
</head>
<body>

    <h1>Calendrier des Rendez-vous</h1>

    <!-- Div pour afficher le calendrier -->
    <div id="calendar"></div>

    <!-- Lien vers jQuery et FullCalendar JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.0.1/dist/fullcalendar.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#calendar').fullCalendar({
                events: '/rendezvous', // Récupérer les rendez-vous depuis le backend
                editable: true,
                droppable: true, // Pour permettre de faire glisser les événements
            });
        });
    </script>

</body>
</html>
