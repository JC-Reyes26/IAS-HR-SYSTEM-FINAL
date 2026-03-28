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

document.addEventListener('DOMContentLoaded', function() {
    // Check kung galing tayo sa leave action (via URL parameters)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success') || urlParams.has('error') || urlParams.has('tab')) {
        // Automatic switch to leave tab kung may action na nangyari
        switchTab('leave');
    }
});

function switchTab(tabName) {
    // Remove active class from all tabs
    document.querySelectorAll('.tab-item').forEach(tab => {
        tab.classList.remove('active');
    });

    // Hide all tab content
    document.querySelectorAll('.tab-content').forEach(content => {
        content.style.display = 'none';
    });

    // Add active class and show target content
    if (tabName === 'attendance') {
        document.querySelector('.tab-item:nth-child(1)').classList.add('active');
        document.getElementById('attendance-section').style.display = 'block';
    } else {
        document.querySelector('.tab-item:nth-child(2)').classList.add('active');
        document.getElementById('leave-section').style.display = 'block';
    }
}