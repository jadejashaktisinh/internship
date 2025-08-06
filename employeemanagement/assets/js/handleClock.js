
import Employee from "./classes/Employe.js";
function handleClock(){

let clockedIn = localStorage.getItem("clockin") ?? false;
let today = new Date().toISOString().split('T')[0];

if (localStorage.getItem("clockDate") != today) {
    localStorage.setItem("clockin", false);
    localStorage.removeItem("attendanceId");
    clockedIn = false;
}
function updateClock() {
    const now = new Date();
    const time = now.toLocaleTimeString();
    $('#clock').text(time);
}
setInterval(updateClock, 1000);
updateClock();

let employe = new Employee();

$(document).ready(function () {
    window.history.pushState({}, $(this).data("target"), `/employee/clock`);

    if (localStorage.getItem("clockin") == "true") {
        $('#status').text('Status: Clocked In').removeClass('text-danger').addClass('text-success');
        $("#toggleBtn").text('Clock Out').removeClass('btn-primary').addClass('btn-danger');


    } else {
        $('#status').text('Status: Clocked Out').removeClass('text-success').addClass('text-danger');
        $("#toggleBtn").text('Clock In').removeClass('btn-danger').addClass('btn-primary');
    }

    $(".container").on("submit", "#leaveForm", function (e) {
        e.preventDefault();
        console.log($("#date").val(), $("#reason").val());

        employe.leave();


    })

    

    $('#toggleBtn').click(function () {
        clockedIn = !clockedIn;
        localStorage.setItem("clockin", clockedIn);

        if (clockedIn) {
            localStorage.setItem("clockDate", today);
            $('#status').text('Status: Clocked In').removeClass('text-danger').addClass('text-success');
            $(this).text('Clock Out').removeClass('btn-primary').addClass('btn-danger');

           

                employe.clockIn();

            
        } else {
            $('#status').text('Status: Clocked Out').removeClass('text-success').addClass('text-danger');
            $(this).text('Clock In').removeClass('btn-danger').addClass('btn-primary');

            employe.clockOut();


        }
    });
})
}
handleClock();

export default handleClock;