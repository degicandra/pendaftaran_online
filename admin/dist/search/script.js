var search 	= document.getElementById('search');
var submit 	= document.getElementById('submit');
var table 	= document.getElementById('table-pasien');

search.addEventListener('keyup', function(){

	//ajax object
	var xhr = new XMLHttpRequest();

	//ajax onReady
	xhr.onreadystatechange = function(){
		if (xhr.readyState == 4 && xhr.status == 200) {
			table.innerHTML = xhr.responseText;
		}
	}

	//execute
	xhr.open('GET', 'search/search.php?search=' + search.value, true);
	xhr.send();

});


function isChecked(chk,Submit) {
    console.log(Submit);
    var myLayer = document.getElementById(Submit);
    if (chk.checked == true) {
        myLayer.disabled = false;
    } else {
        myLayer.disabled = true;
    };
}