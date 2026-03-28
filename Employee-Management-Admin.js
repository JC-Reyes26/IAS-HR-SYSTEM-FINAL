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

function openModal() {
    document.getElementById('employeeModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('employeeModal').style.display = 'none';
}

function toggleJobDept(type) {
    const prefix = (type === 'edit') ? 'edit_' : '';
    const roleSelect = document.getElementById(prefix + 'role'); 
    const jobDeptGroup = document.getElementById(prefix + 'jobDeptGroup');
    const jobDeptSelect = document.getElementById(prefix + 'jobDept');

    if (roleSelect && roleSelect.value === 'employee') {
        jobDeptGroup.style.display = 'block';
        if (jobDeptSelect) jobDeptSelect.required = true;
    } else {
        if (jobDeptGroup) jobDeptGroup.style.display = 'none';
        if (jobDeptSelect) {
            jobDeptSelect.required = false;
            jobDeptSelect.value = "";
        }
    }
}

function confirmDelete(id) {
    const modal = document.getElementById('deleteConfirmModal');
    const deleteBtn = document.getElementById('finalDeleteBtn');
    
    // I-set ang href ng delete button para ituro sa tamang ID
    deleteBtn.href = 'delete_employee.php?id=' + id;
    modal.style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteConfirmModal').style.display = 'none';
}

function openEditModal(id, name, username, role, dept, salary, email) {
    document.getElementById('editEmployeeModal').style.display = 'flex';
    
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_fullname').value = name;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_email').value = email; 
    
    const salaryField = document.querySelector('#editEmployeeModal input[name="basic_salary"]');
    if(salaryField) salaryField.value = salary;

    const editRole = document.getElementById('edit_role');
    editRole.value = role;
    
    toggleJobDept('edit'); 

    if (role === 'employee') {
        const editDeptSelect = document.getElementById('edit_jobDept');
        editDeptSelect.value = dept;
    }
}

window.closeEditModal = function() {
    const modal = document.getElementById('editEmployeeModal');
    if (modal) modal.style.display = 'none';
};


document.addEventListener('DOMContentLoaded', function() {

    // Para sa Success Alert
    const alert = document.getElementById('successAlert');
    if (alert) {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500); 
        }, 4000);
    }

    // Para sa Error Alert
    const errorAlert = document.getElementById('errorAlert');
    if (errorAlert) {
        setTimeout(() => {
            errorAlert.style.opacity = "0";
            setTimeout(() => errorAlert.remove(), 500);
        }, 4000); // 4 seconds para mabasa ang warning
    }
});

