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

function updateClock() {
    const clockElement = document.getElementById('clock');
    const bundyTime = document.getElementById('bundy-time');
    const bundyDate = document.getElementById('bundy-date');
    
    const now = new Date();
    
    // Time Formatting
    let hours = now.getHours();
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12 || 12;
    const hoursStr = String(hours).padStart(2, '0');
    
    const timeString = `${hoursStr}:${minutes}:${seconds} ${ampm}`;

    if (clockElement) clockElement.innerText = timeString;
    if (bundyTime) bundyTime.innerText = timeString;

    if (bundyDate) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        bundyDate.innerText = now.toLocaleDateString('en-US', options);
    }
}

setInterval(updateClock, 1000);
updateClock();

document.addEventListener('DOMContentLoaded', function() {
    const toasts = document.querySelectorAll('.toast');

    toasts.forEach(toast => {
        // Mawawala pagkatapos ng 4 seconds
        setTimeout(() => {
            toast.classList.add('fade-out');
            
            setTimeout(() => {
                toast.remove();
                
                // Linisin ang URL para hindi mag-loop ang alert sa refresh
                const url = new URL(window.location);
                url.searchParams.delete('success');
                url.searchParams.delete('error');
                window.history.replaceState({}, '', url);
                
            }, 500); 
        }, 4000);
    });
});

function closeToast() {
    const toast = document.getElementById('status-toast');
    if (toast) {
        toast.classList.remove('active');
        setTimeout(() => {
            toast.remove();

            const url = new URL(window.location);
            url.searchParams.delete('success');
            url.searchParams.delete('error');
            window.history.replaceState({}, '', url);
        }, 500);
    }
}

function viewPayslip(id) {
    const detailContainer = document.getElementById('payslipDetail');
    
    // Add active class to the clicked item (optional UI polish)
    document.querySelectorAll('.payslip-item').forEach(item => item.classList.remove('active'));
    event.currentTarget.classList.add('active');

    // Fetch data via AJAX
    fetch('fetch_payslip_details.php?id=' + id)
        .then(response => response.text())
        .then(data => {
            detailContainer.innerHTML = data;
        })
        .catch(err => {
            detailContainer.innerHTML = '<p style="color:red;">Error loading payslip details.</p>';
        });
}


