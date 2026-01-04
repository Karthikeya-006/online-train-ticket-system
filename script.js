/* =====================================================
   COMMON UTILITIES
===================================================== */

// Get query parameter from URL
function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

/* =====================================================
   LOGIN
===================================================== */

function handleLogin(event) {
    event.preventDefault();

    const email = document.querySelector("input[name='email']").value;
    const password = document.querySelector("input[name='password']").value;

    fetch("../backend/login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: email=${email}&password=${password}
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "LOGIN_SUCCESS") {
            if (data.role === "admin") {
                window.location.href = "admin.html";
            } else {
                window.location.href = "search.html";
            }
        } else {
            alert("Invalid email or password");
        }
    })
    .catch(() => alert("Server error"));
}

/* =====================================================
   REGISTER (FRONTEND VALIDATION)
===================================================== */

function handleRegister(event) {
    const password = document.querySelector("input[name='password']").value;

    if (password.length < 6) {
        alert("Password must be at least 6 characters");
        event.preventDefault();
        return false;
    }
    return true;
}

/* =====================================================
   SEARCH TRAINS
===================================================== */

function searchTrains(event) {
    event.preventDefault();

    const source = document.querySelector("input[name='source']").value;
    const destination = document.querySelector("input[name='destination']").value;
    const date = document.querySelector("input[name='date']").value;

    fetch(../backend/searchTrains.php?source=${source}&destination=${destination}&date=${date})
        .then(res => res.json())
        .then(trains => {
            const resultDiv = document.getElementById("searchResults");
            if (!resultDiv) return;

            resultDiv.innerHTML = "";

            if (trains.length === 0) {
                resultDiv.innerHTML = "<p>No trains found.</p>";
                return;
            }

            trains.forEach(train => {
                resultDiv.innerHTML += `
                    <p>
                        🚆 <b>${train.train_name}</b><br>
                        ${train.source} ➝ ${train.destination}<br>
                        Date: ${train.travel_date}<br>
                        Seats: ${train.seats}<br>
                        <button onclick="goToBooking(${train.id})">Book</button>
                    </p>
                    <hr>
                `;
            });
        });
}

function goToBooking(trainId) {
    window.location.href = booking.html?train_id=${trainId};
}

/* =====================================================
   BOOKING PAGE
===================================================== */

function confirmBooking(event) {
    event.preventDefault();

    const trainId = document.querySelector("input[name='train_id']").value;

    fetch("../backend/bookTicket.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: train_id=${trainId}
    })
    .then(res => res.text())
    .then(msg => {
        if (msg === "BOOKING_SUCCESS") {
            alert("Ticket booked successfully!");
            window.location.href = "mybookings.html";
        } else {
            alert(msg);
        }
    });
}

/* Auto-fill train_id on booking page */
document.addEventListener("DOMContentLoaded", () => {
    const trainId = getQueryParam("train_id");
    const trainInput = document.querySelector("input[name='train_id']");
    if (trainInput && trainId) {
        trainInput.value = trainId;
    }

    // Load bookings automatically if page is mybookings.html
    if (document.getElementById("bookingResults")) {
        loadBookings();
    }
});

/* =====================================================
   MY BOOKINGS
===================================================== */

function loadBookings() {
    fetch("../backend/myBookings.php")
        .then(res => res.json())
        .then(bookings => {
            const container = document.getElementById("bookingResults");
            if (!container) return;

            container.innerHTML = "";

            if (bookings.length === 0) {
                container.innerHTML = "<p>No bookings found.</p>";
                return;
            }

            bookings.forEach(b => {
                container.innerHTML += `
                    <p>
                        🚆 <b>${b.train_name}</b><br>
                        ${b.source} ➝ ${b.destination}<br>
                        Travel Date: ${b.travel_date}<br>
                        Booked On: ${b.booking_date}
                    </p>
                    <hr>
                `;
            });
        });
}

/* =====================================================
   LOGOUT
===================================================== */

function logout() {
    window.location.href = "../backend/logout.php";
}