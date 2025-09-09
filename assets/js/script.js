const form = document.getElementById('form');
const firstname = document.getElementById('firstname');
const middlename = document.getElementById('middlename');
const familyname = document.getElementById('familyname');
const suffix = document.getElementById('suffix');
const contactNum = document.getElementById('contactNum');
const section = document.getElementById('section');
const batch = document.getElementById('batch');
const schoolId = document.getElementById('schoolId')



const nameRegex = /^[\p{Lu}][\p{L}\s-]*$/u;
const isValidName = (name) => nameRegex.test(name);

const contactRegex = /^09\d{9}$/;
const isValidContact = (contact) => contactRegex.test(contact);

const sectionRegex = /^[0-9][A-Z]$/;
const isValidSection = (sect) => sectionRegex.test(sect);

const batchRegex = /^[0-9]{2}$/;
const isValidBatch = (valBacth) => batchRegex.test(valBacth);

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
    const firstnameValue = firstname.value.trim();
    const middlenameValue = middlename.value.trim();
    const familynameValue = familyname.value.trim();
    const suffixValue = suffix.value.trim();
    const contactValue = contactNum.value.trim();
    const sectionValue = section.value.trim();
    const batchValue = batch.value.trim();
    const schoolIdValue = schoolId.value.trim();

    let isValid = true;

    if (firstnameValue === '') {
        setError(firstname, 'First name is required');
        isValid = false;
    } else if (!isValidName(firstnameValue)) {
        setError(firstname, 'First letter must be uppercase and only letters, spaces, or hyphens allowed');
        isValid = false;
    } else {
        setSuccess(firstname);
    }

    if (middlenameValue !== '' && !isValidName(middlenameValue)) {
        setError(middlename, 'Middle name must be uppercase and only contain letters, spaces, or hyphens');
        isValid = false;
    } else {
        setSuccess(middlename);
    }

    if (familynameValue === '') {
        setError(familyname, 'Family name is required');
        isValid = false;
    } else if (!isValidName(familynameValue)) {
        setError(familyname, 'Family name must be uppercase and only contain letters, spaces, or hyphens');
        isValid = false;
    } else {
        setSuccess(familyname);
    }

    if (suffixValue !== '' && !isValidName(suffixValue)) {
        setError(suffix, 'Suffix must be uppercase and only contain letters, spaces, or hyphens');
        isValid = false;
    } else {
    setSuccess(suffix);
    }

    if (contactValue === ''){
        setError(contactNum, 'Contact number is required');
        isValid = false;
    } else if (!isValidContact(contactValue)){
        setError(contactNum, 'Contact number must start with 09* and be 11 digits');
        isValid = false;
    } else {
        setSuccess(contactNum);
    }

    if (sectionValue === ''){
        setError(section, 'Section is required');
        isValid = false;
    } else if (!isValidSection(sectionValue)) {
        setError (section, 'Section must be in the format: 1 digit + 1 uppercase letter (e.g., 5G)');
        isValid = false;
    } else {
        setSuccess(section);
    }

    if (batchValue === '') {
        setError (batch, 'Batch is required');
        isValid = false;
    } else if (!isValidBatch(batchValue)) {
        setError (batch, 'Batch must be exactly 2 digits');
        isValid = false;
    } else {
        setSuccess(batch);
    }

    if (schoolIdValue === '') {
        setError (schoolId, 'School Id is required');
        isValid = false;
    } else if (!isValidSchoolId(schoolIdValue)) {
        setError (schoolId, 'School ID must be in the format: 2023-33-166');
        isValid = false;
    } else {
        setSuccess(schoolId);
    }

    return isValid;
};