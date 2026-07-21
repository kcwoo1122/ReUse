var previewImage = function(event){
    var output = document.getElementById('preview');
    var label = document.getElementById('uploadLabel');

    console.log("Found label:", label); // Check your console (F12) to see if this prints the element

    if (label) {
        label.style.display = 'none';
    } else {
        console.error("Could not find the label with id 'uploadLabel'");
    }
    
    label.style.setProperty('display', 'none', 'important');

    output.src = URL.createObjectURL(event.target.files[0]);
    output.style.display = 'flex'; //show the image 

    output.onload = function(){
        URL.revokeObjectURL(output.src)
    }
};