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

window.onload = function() {
    // 1. Payroll Chart Logic
    const payrollCanvas = document.getElementById('payrollChart');
    if (payrollCanvas) {
        // Kunin ang data mula sa HTML attributes
        const netPay = payrollCanvas.dataset.net;
        const deductions = payrollCanvas.dataset.deduction;

        const ctx1 = payrollCanvas.getContext('2d');
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: ['Net Pay', 'Deductions (Est.)'],
                datasets: [{
                    data: [netPay, deductions],
                    backgroundColor: ['#0ea5e9', '#ef4444']
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    // 2. Attendance Chart Logic
    const attendanceCanvas = document.getElementById('attendanceChart');
    if (attendanceCanvas) {
        const totalLates = attendanceCanvas.dataset.lates;

        const ctx2 = attendanceCanvas.getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: ['Current Period'],
                datasets: [{
                    label: 'Total Late Minutes',
                    data: [totalLates],
                    backgroundColor: '#f59e0b'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
}

// Function para sa Export simulation
document.addEventListener('DOMContentLoaded', function() {
    
    // === 1. EXCEL EXPORT LOGIC ===
    const btnExcel = document.querySelector('.btn-excel');
    if (btnExcel) {
        btnExcel.addEventListener('click', function() {
            // Kunin ang table element
            const table = document.querySelector(".table-container table");
            
            // I-convert ang table papuntang Excel Workbook
            const wb = XLSX.utils.table_to_book(table, { sheet: "Report Preview" });
            
            // I-download ang file
            XLSX.writeFile(wb, "AURA_Report_Export.xlsx");
        });
    }

    // === 2. PDF EXPORT LOGIC ===
    const btnPdf = document.querySelector('.btn-pdf');
    if (btnPdf) {
        btnPdf.addEventListener('click', function() {
            const element = document.querySelector(".report-section-card"); // Ito ang i-eexport natin
            
            const options = {
                margin:       [10, 10],
                filename:     'AURA_Official_Report.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };

            // Simulan ang export process
            btnPdf.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Generating...';
            
            html2pdf().set(options).from(element).save().then(() => {
                btnPdf.innerHTML = '<i class="fa-solid fa-file-pdf"></i> Export PDF';
            });
        });
    }
});