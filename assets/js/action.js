let selectedRow = null;
const editBtn = document.getElementById("edit-btn");
const cancelBtn = document.getElementById("cancel-btn");
const modal = document.getElementById("modal");
const addBtn = document.querySelector(".add-btn");
const deleteBtn = document.querySelector(".delete-btn");

modal.classList.remove("open");

document.addEventListener("DOMContentLoaded", () => {
    const rows = document.querySelectorAll(".student-data tbody tr");

    rows.forEach(row => {
        row.addEventListener("click", () => {
            
            rows.forEach(r => r.classList.remove("selected"));

            
            row.classList.add("selected");
            selectedRow = row;

            
            const profileName = document.getElementById("profileName");
            profileName.textContent =
                row.dataset.firstname + " " + row.dataset.familyname;
        });
    });
});


editBtn.addEventListener("click", () => {
    if (!selectedRow) return alert("Please select a student to edit.");

    document.getElementById("editId").value = selectedRow.dataset.id || "";
    document.getElementById("editFirstname").value = selectedRow.dataset.firstname || "";
    document.getElementById("editMiddlename").value = selectedRow.dataset.middlename || "";
    document.getElementById("editFamilyname").value = selectedRow.dataset.familyname || "";
    document.getElementById("editSuffix").value = selectedRow.dataset.suffix || "";
    document.getElementById("editContactNum").value = selectedRow.dataset.contact || "";
    document.getElementById("editSection").value = selectedRow.dataset.section || "";
    document.getElementById("editTechnology").value = selectedRow.dataset.technology || "";
    document.getElementById("editBatch").value = selectedRow.dataset.batch || "";
    document.getElementById("editSchoolId").value = selectedRow.dataset.schoolid || "";

    modal.classList.add("open");
});


cancelBtn.addEventListener("click", () => {
    modal.classList.remove("open");
});

window.addEventListener("click", e => {
    if (e.target === modal) modal.classList.remove("open");
});


deleteBtn.addEventListener("click", () => {
    if (!selectedRow) return alert("Please select a student to delete.");

    if (confirm("Are you sure you want to delete this student?")) {
        const studentId = selectedRow.dataset.id;
        window.location.href = `dashboard.php?delete=${studentId}`;
    }
});
