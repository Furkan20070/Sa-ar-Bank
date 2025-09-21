function openSignInInterface()
{
	var collapse = document.getElementsByClassName("mainbuttons");
	for (var i = 0; i < collapse.length; i++)
	{
		collapse[i].style.display = "none";
	}

	var signInForm = document.getElementById("kayitForm");
	signInForm.style.display = "block";
}

function loadVirtualMoney()
{
	
}