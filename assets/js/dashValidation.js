const form = document.getElementById('edit-form');
const editFirstname = document.getElementById('editFirstname');
const editMiddlename = document.getElementById('editMiddlename');
const editFamilyname = document.getElementById('editFamilyname');
const editSuffix = document.getElementById('editSuffix');
const editContactNum = document.getElementById('editContactNum');
const editSection = document.getElementById('editSection');
const editBatch = document.getElementById('editBatch');
const editSchoolId = document.getElementById('editSchoolId'); 



const nameRegex = /^[\p{Lu}][\p{L}\s-]*$/u;
const isValidName = (name) => nameRegex.test(name);

const contactRegex = /^09\d{9}$/;
const isValidContact = (contact) => contactRegex.test(contact);

const sectionRegex = /^[0-9][A-Z]$/;
const isValidSection = (sect) => sectionRegex.test(sect);

const batchRegex = /^[0-9]{2}$/;
const isValidBatch = (valBatch) => batchRegex.test(valBatch);

const schoolIdRegex = /^[0-9]{4}-[0-9]{2}-[0-9]{2,3}$/;
const isValidSchoolId = (valSchoolId) => schoolIdRegex.test(valSchoolId);


form.addEventListener('submit', e => { 
    e.preventDefault();

    if (validateInputs()) {
        form.submit();
    }
});

const setError = (element, message) => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = message;
    inputControl.classList.add('error');
    inputControl.classList.remove('success');
}

const setSuccess = element => {
    const inputControl = element.parentElement;
    const errorDisplay = inputControl.querySelector('.error');

    errorDisplay.innerText = '';
    inputControl.classList.add('success');
    inputControl.classList.remove('error');
}


const validateInputs = () => {
    const editFirstnameValue = editFirstname.value.trim();
    const editMiddlenameValue = editMiddlename.value.trim();
    const editFamilynameValue = editFamilyname.value.trim();
    const editSuffixValue = editSuffix.value.trim();
    const editContactValue = editContactNum.value.trim();
    const editSectionValue = editSection.value.trim();
    const editBatchValue = editBatch.value.trim();
    const editSchoolIdValue = editSchoolId.value.trim();

    let isValid = true;

    
    if (editFirstnameValue === '') {
        setError(editFirstname, 'First name is required');
        isValid = false;
    } else if (!isValidName(editFirstnameValue)) {
        setError(editFirstname, 'First letter must be uppercase and only letters, spaces, or hyphens allowed');
        isValid = false;
    } else {
        setSuccess(editFirstname);
    }

    
    if (editMiddlenameValue !== '' && !isValidName(editMiddlenameValue)) {
        setError(editMiddlename, 'Middle name must be uppercase and only contain letters, spaces, or hyphens');
        isValid = false;
    } else {
        setSuccess(editMiddlename);
    }

    
    if (editFamilynameValue === '') {
        setError(editFamilyname, 'Family name is required');
        isValid = false;
    } else if (!isValidName(editFamilynameValue)) {
        setError(editFamilyname, 'Family name must be uppercase and only contain letters, spaces, or hyphens');
        isValid = false;
    } else {
        setSuccess(editFamilyname);
    }

    
    if (editSuffixValue !== '' && !isValidName(editSuffixValue)) {
        setError(editSuffix, 'Suffix must be uppercase and only contain letters, spaces, or hyphens');
        isValid = false;
    } else {
        setSuccess(editSuffix);
    }

    
    if (editContactValue === '') {
        setError(editContactNum, 'Contact number is required');
        isValid = false;
    } else if (!isValidContact(editContactValue)) {
        setError(editContactNum, 'Contact number must start with 09* and be 11 digits');
        isValid = false;
    } else {
        setSuccess(editContactNum);
    }

    
    if (editSectionValue === '') {
        setError(editSection, 'Section is required');
        isValid = false;
    } else if (!isValidSection(editSectionValue)) {
        setError(editSection, 'Section must be in the format: 1 digit + 1 uppercase letter (e.g., 5G)');
        isValid = false;
    } else {
        setSuccess(editSection);
    }

    
    if (editBatchValue === '') {
        setError(editBatch, 'Batch is required');
        isValid = false;
    } else if (!isValidBatch(editBatchValue)) {
        setError(editBatch, 'Batch must be exactly 2 digits');
        isValid = false;
    } else {
        setSuccess(editBatch);
    }

    
    if (editSchoolIdValue === '') {
        setError(editSchoolId, 'School ID is required');
        isValid = false;
    } else if (!isValidSchoolId(editSchoolIdValue)) {
        setError(editSchoolId, 'School ID must be in the format: 2023-33-166');
        isValid = false;
    } else {
        setSuccess(editSchoolId);
    }

    return isValid;
};
