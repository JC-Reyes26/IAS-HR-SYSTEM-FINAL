const allSideMenu = document.querySelectorAll('nav ul li a');

allSideMenu.forEach(item=> {
    const li = item.parentElement;

    item.addEventListener('click', function () {
        allSideMenu.forEach(i=> {
            i.parentElement.classList.remove('active');
        })
        li.classList.add('active');
    })
})

// Menubar action for hiding side bar
const menuBar = document.querySelector('nav .bx-menu');
const sidebar = document.querySelector('nav');

menuBar.addEventListener('click', function() {
    sidebar.classList.toggle('hide');

})

// 1. REAL-TIME CLOCK FUNCTION
function updateClock() {
    const clockElement = document.getElementById('clock');
    const now = new Date();
    
    // Format: HH:MM:SS AM/PM
    let hours = now.getHours();
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    
    hours = hours % 12;
    hours = hours ? hours : 12;
    const hoursStr = String(hours).padStart(2, '0');

    clockElement.innerText = `${hoursStr}:${minutes}:${seconds} ${ampm}`;
}

// Update clock every 1 second
setInterval(updateClock, 1000);
updateClock(); // Run immediately on load

// Profile dropdown logic
const userPill = document.getElementById('profileToggle');
const dropdown = document.querySelector('.profile-link');

if (userPill) {
    userPill.addEventListener('click', function (e) {
        dropdown.classList.toggle('open');
        e.stopPropagation();
    });
}

document.addEventListener('click', function (e) {
    if (dropdown && !userPill.contains(e.target)) {
        dropdown.classList.remove('open');
    }
});

// Close dropdown when clicking anywhere else
window.addEventListener('click', function () {
    if (dropdownMenu && dropdownMenu.classList.contains('open')) {
        dropdownMenu.classList.remove('open');
    }
});

// Check session status every 5 seconds
setInterval(function() {
    fetch('check_session.php')
        .then(response => response.text())
        .then(status => {
            if (status === 'expired') {
                // RED ALERT: May ibang nag-login o na-expire ang session
                window.location.href = "Login-Page.php?error=Session invalidated. Someone else logged in or your session expired.";
            }
        });
}, 5000); // 5 seconds interval


// 1. Set current date in header
const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
const dateElement = document.getElementById('current-date');
if (dateElement) {
    dateElement.innerText = new Date().toLocaleDateString('en-US', dateOptions);
}

// 2. Department Doughnut Chart
const deptCanvas = document.getElementById('deptChart');
if (deptCanvas) {
    const ctxDept = deptCanvas.getContext('2d');
    new Chart(ctxDept, {
        type: 'doughnut',
        data: {
            labels: ['Housekeeping', 'Front Desk', 'F&B', 'Maintenance'],
            datasets: [{
                data: [
                    deptCanvas.dataset.hk, 
                    deptCanvas.dataset.fd, 
                    deptCanvas.dataset.fb, 
                    deptCanvas.dataset.maint
                ],
                backgroundColor: ['#0ea5e9', '#f59e0b', '#10b981', '#6366f1'],
                borderWidth: 0
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            },
            cutout: '70%'
        }
    });
}

// 3. Attendance Bar Chart
const attCanvas = document.getElementById('attendanceChart');
if (attCanvas) {
    const ctxAtt = attCanvas.getContext('2d');
    new Chart(ctxAtt, {
        type: 'bar',
        data: {
            labels: JSON.parse(attCanvas.dataset.days),
            datasets: [{
                label: 'Employees Present',
                data: JSON.parse(attCanvas.dataset.counts),
                backgroundColor: 'rgba(14, 165, 233, 0.8)',
                borderRadius: 5,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { 
                    beginAtZero: true, 
                    ticks: { stepSize: 1 } 
                }
            }
        }
    });
}
