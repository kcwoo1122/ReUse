function checkSelection(){
    var claimId = document.getElementById('claim_id').value;

    if(claimId === "" || claimId === null){
        alert("Please select an email from the list before sending");
        return false;
    }
    
    return true;
}