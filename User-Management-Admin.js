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

function confirmReset(id, username) {
    const modal = document.getElementById('resetConfirmModal');
    const userIdInput = document.getElementById('reset_user_id');
    const userNameDisplay = document.getElementById('targetUserName');
    
    userIdInput.value = id;
    userNameDisplay.innerText = username;
    modal.style.display = 'flex';
}

function closeResetModal() {
    document.getElementById('resetConfirmModal').style.display = 'none';
}

function openPermissionModal(id, username, role, email) {
    document.getElementById('editPermissionModal').style.display = 'flex';
    
    document.getElementById('perm_user_id').value = id;
    document.getElementById('perm_username').value = username; 
    document.getElementById('perm_role').value = role;
    document.getElementById('perm_display_username').innerText = "@" + username;
    document.getElementById('perm_display_email').innerText = email;
}


document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('status-toast');
    if (toast) {
        // Auto-close after 4 seconds
        setTimeout(() => {
            toast.style.transition = "all 0.5s ease";
            toast.style.opacity = "0";
            toast.style.transform = "translate(-50%, -20px)";
            
            setTimeout(() => {
                toast.remove();
                // Linisin ang URL para hindi mag-trigger ulit sa refresh
                const url = new URL(window.location);
                url.searchParams.delete('success');
                url.searchParams.delete('error');
                window.history.replaceState({}, '', url);
            }, 500);
        }, 4000);
    }
});