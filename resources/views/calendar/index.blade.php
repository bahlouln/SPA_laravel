<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Calendar</title>

    <!-- FullCalendar CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.0-beta2/css/bootstrap.min.css">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- JavaScript dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.0-beta2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>



<!-- Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">ajouter evenement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mt-3">
                    <label for="idService">Service</label>
                    <select class="form-control" id="idService" name="idService">
                        <option value="">Selectionner Service</option>
                        @foreach ($services as $service)
                        <option value="{{ $service->idService }}">{{ $service->nomS }}</option>
                        @endforeach
                    </select>
                    <span id="serviceError" class="text-danger"></span>
                </div>

                <div class="form-group mt-3">
                    <label for="id_personnel">Personnel</label>
                    <select class="form-control" id="id_personnel" name="id_personnel">
                        <option value="">Selectionner Personnel</option>
                        @foreach ($personnels as $personnel)
                        <option value="{{ $personnel->id_personnel }}">{{ $personnel->nom }}</option>
                        @endforeach
                    </select>
                    <span id="staffError" class="text-danger"></span>
                </div>

                <div class="form-group mt-3">
                    <label for="clientFirstName">Prenom du client</label>
                    <input type="text" class="form-control" id="clientFirstName" placeholder="Enter first name">
                    <span id="clientFirstNameError" class="text-danger"></span>
                </div>

                <div class="form-group mt-3">
                    <label for="clientLastName">Nom du client</label>
                    <input type="text" class="form-control" id="clientLastName" placeholder="Enter last name">
                    <span id="clientLastNameError" class="text-danger"></span>
                </div>

                <div class="form-group mt-3">
                    <label for="clientPhone">telephone</label>
                    <input type="text" class="form-control" id="clientPhone" placeholder="Enter phone">
                    <span id="clientPhoneError" class="text-danger"></span>
                </div>

                <div class="form-group mt-3">
                    <label for="clientEmail"> Email</label>
                    <input type="email" class="form-control" id="clientEmail" placeholder="Enter email">
                    <span id="clientEmailError" class="text-danger"></span>
                </div>
                
                <div class="form-group mt-3">
                    <label for="clientGenre"> Genre</label>
                    <select class="form-control" id="clientGenre">
                        <option value="">Selectionner Genre</option>
                        <option value="Homme">Homme</option>
                        <option value="Femme">Femme</option>
                    </select>
                    <span id="clientGenreError" class="text-danger"></span>
                </div>

                <div class="form-group">
                    <label for="start_date"> Date debut</label>
                    <input type="datetime-local" class="form-control" id="start_date">
                    <span id="startDateError" class="text-danger"></span>
                </div>

                <div class="form-group">
                    <label for="end_date"> Date fin</label>
                    <input type="datetime-local" class="form-control" id="end_date">
                    <span id="endDateError" class="text-danger"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">fermer</button>
                <button type="button" id="saveBtn" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Calendar -->
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center mt-5">Calendrier</h1>
            <div class="col-md-11 offset-1 mt-5 mb-5">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var events = [];

    $('#calendar').fullCalendar({
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay',
        },
        events: events,
        selectable: true,
        selectHelper: true,
        select: function(start, end) {
            var myModal = new bootstrap.Modal(document.getElementById('bookingModal'));
            myModal.show();

            $('#start_date').val(start.format('YYYY-MM-DDTHH:mm'));
            $('#end_date').val(end.format('YYYY-MM-DDTHH:mm'));

            $('#saveBtn').off('click').on('click', function() {
                var service = $('#idService').val();
                var staff = $('#id_personnel').val();
                var clientFirstName = $('#clientFirstName').val();
                var clientLastName = $('#clientLastName').val();
                var clientPhone = $('#clientPhone').val();
                var clientEmail = $('#clientEmail').val();
                var clientGenre = $('#clientGenre').val();
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();

                // Validation
                if (!service || !staff || !clientFirstName || !clientLastName || !clientPhone || !clientEmail || !clientGenre || !start_date || !end_date) {
                    Swal.fire("Error", "Please fill in all required fields", "error");
                    return;
                }

                $.ajax({
                    url: '/clients',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        prenom: clientFirstName,
                        nom: clientLastName,
                        telephone: clientPhone,
                        email: clientEmail,
                        genre: clientGenre,
                        adresse: 'Some address',
                    },
                    success: function(data) {
                        Swal.fire("Success", "Client added successfully", "success");
                        $('#calendar').fullCalendar('renderEvent', {
                            id: data.id,
                            title: service,
                            start: start_date,
                            end: end_date
                        }, true);

                        myModal.hide();
                        $('#bookingModal').find('input, select').val('');
                    },
                    error: function() {
                        Swal.fire("Error", "Something went wrong", "error");
                    }
                });
            });
        },
        editable: true,
        eventClick: function(event) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/calendar/destroy/' + event.id,
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}',
                        },
                        success: function() {
                            $('#calendar').fullCalendar('removeEvents', event.id);
                            Swal.fire('Deleted!', 'Your event has been deleted.', 'success');
                        },
                        error: function() {
                            Swal.fire('Error!', 'Failed to delete the event', 'error');
                        }
                    });
                }
            });
        }
    });
});
</script>

</body>
</html>
