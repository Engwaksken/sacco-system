//////////////new loan button die before click calculate
function change(){
                var src= document.getElementById("sourceTextField");
                var dest= document.getElementById("destinationTextField");
                dest.value=src.value;
            }
        function enableButton2() {
            document.getElementById("button2").disabled = false;
        }
	
        function enableCalculate() {
            document.getElementById("Calculate").disabled = false;
        }

var wwOpenInstalled;
if (wwOpenInstalled || parent.wwOpenInstalled) {
	if (window.Event) {
		document.captureEvents (Event.MOUSEUP);
	}
	document.onmouseup = (parent.wwOpenInstalled) ? parent.wwOnMouseUp : wwOnMouseUp;
}
/////////