function selectRow(clickedRow, claimId, email, fullPath, desc, title){
    var allRows = document.querySelectorAll('.selectable-row');
    allRows.forEach(row => {row.classList.remove('selected');});

    clickedRow.classList.add('selected');

    document.getElementById('claim_id').value = claimId;
    document.getElementById('user_email').value = email;

    var imgTag = document.getElementById('display_image');
    if(imgTag){
        imgTag.src = fullPath;
        imgTag.style.display = 'flex';
    }

    var descTag = document.getElementById('item_description');
    if (descTag) {
        descTag.innerText = desc;
    }

    var titleTag = document.getElementById('title');
    if (titleTag) {
        titleTag.innerText = title;
    }

    // console.log("Selected Claim ID: ",claimId);
}

