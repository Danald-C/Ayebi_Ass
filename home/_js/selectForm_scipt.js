// JavaScript Document


/*Take care of Select boxes*/
var x, i, j, select_element, a, b, c;

// Parent div
x = document.getElementsByClassName("selectOpt");

// Loop through each of the parent divs on the page
for(i=0; i<x.length; i++){
	// Select 
	select_element = x[i].getElementsByTagName("select")[0];
	
	// Get the custon width assigned to the parent
	var selWidth = x[i].getAttribute("width");
	// and apply it as a rule to itself
	$(x[i]).css("width", selWidth);
	
	// A div to hold the selected item of the SELECT. Normally the default is selected
	a = document.createElement("DIV");
	a.setAttribute("class", "select-selected");
	// .options[] is the array of the options or items in the SELECT
	// .selectedIndex is the selected item in the .options[] array
	a.innerHTML = select_element.options[select_element.selectedIndex].innerHTML;
	// Place the selected item (a) into the parent div (x)
	x[i].appendChild(a);
	
	// A div containing the duplicated items (c) of the selects options array
	b = document.createElement("DIV");
	b.setAttribute("class", "select-items select-hide");
	
	// Loop through the select for the number of options in it
	for(j=1; j<select_element.length; j++){
		// A div for each option item in the SELECT
		c = document.createElement("DIV");
		c.innerHTML = select_element.options[j].innerHTML;
		
		// Add a click event for each of the div holding the options item c
		c.addEventListener("click", function(e){
			var y, i, k, s, h;
			
			// When clicked, go up twice (b parent-div)
			// get a SELECT element inside it
			s = this.parentNode.parentNode.getElementsByTagName("select")[0];
			
			// Go up once (b) & find sibling (a)
			h = this.parentNode.previousSibling; // (h) is now (a)
			
			// Loop through the select element again
			for(i=0; i<s.length; i++){
				// Contents of each item in the options array of the select
				// Contents of the clicked c
				if(s.options[i].innerHTML == this.innerHTML){
					// Make or change the selected-index of the select to the corresponding number
					// The select's selected-index now has a value from its options array corresponding with the assigned number
					s.selectedIndex = i;
					
					// Change the selected index (a) content to the clicked item (c) options array
					h.innerHTML = this.innerHTML; // (h) is (a)
					
					// Go up once (b) & get an element inside it with this classname
					y = this.parentNode.getElementsByClassName("same-as-selected");
					
					// Loop through all elements returned for (y)
					for(k=0; k<y.length; k++){
						// Remove the class attr for each one
						y[k].removeAttribute("class");
					}
					// Make just the clicked item (c) have that class name
					this.setAttribute("class", "same-as-selected");
					break;
				}
			}
			h.click();
		});
		
		// Append (c) which is the duplicate of the options array of the select
		b.appendChild(c);
	}
	
	// Now make (b) also a child of (x)
	x[i].appendChild(b);
	
	$(document.getElementsByClassName("select-items")).css("width", selWidth);
	
	// Event handler for (a) selected index
	a.addEventListener("click", function(e){
		// Make sure just this when clicked will not also call other click events
		e.stopPropagation();
		
		// Pass (a) selected index
		closeAllSelect(this);
		
		// Find next sibling (b) of selected index duplicate (a)
		this.nextSibling.classList.toggle("select-hide");
		
		// The arrow on (a) should always toggle
		this.classList.toggle("select-arrow-active");
	});
}
function closeAllSelect(elem){
	// (elem is a) selected index
	
	var x, y, i, arrNo = [];
	
	// Get the container holding the duplicated options array (b)
	x = document.getElementsByClassName("select-items");
	
	// Get the duplicated selected index
	y = document.getElementsByClassName("select-selected");
	
	// Loop through selected index 'although it's one, just to avoid replication'
	for(i=0; i<y.length; i++){
		// If any found
		if(elem == y[i]){
			// Get it's corresponding number
			arrNo.push(i)
		}else{
			// Else if not found, make sure no other has this class
			y[i].classList.remove("select-arrow-active");
		}
	}
	
	// Loop through the duplicated options array (b)
	for(i=0; i<x.length; i++){
		// arrNo contains corresponded number of selected index
		// if it happens to be the same as any of the numbers here
		if(arrNo.indexOf(i)){
			// a select has been made, close the options array (b)
			x[i].classList.add("select-hide");
		}
	}
}

// Close the options array (b) when any part of the document is clicked
document.addEventListener("click", closeAllSelect);