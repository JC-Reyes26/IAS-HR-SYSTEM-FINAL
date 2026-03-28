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


function viewPayslip(id, element) {
    // 1. Highlight the selected item
    document.querySelectorAll('.payslip-item').forEach(item => item.classList.remove('active'));
    element.classList.add('active');

    const detailArea = document.getElementById('payslipDetail');

    // 2. Show smooth loading spinner
    detailArea.innerHTML = `
        <div style="text-align: center; padding-top: 150px;">
            <i class="fa-solid fa-spinner fa-spin" style="font-size: 40px; color: var(--bluehover);"></i>
            <p style="margin-top: 15px; color: var(--text-light);">Generating breakdown...</p>
        </div>
    `;

    // 3. AJAX Fetch
    fetch('fetch_payslip_details.php?id=' + id)
        .then(response => response.text())
        .then(html => {
            detailArea.innerHTML = html;
        })
        .catch(err => {
            detailArea.innerHTML = '<p style="color:red; text-align:center; padding-top:50px;">Network Error. Please try again.</p>';
        });
}