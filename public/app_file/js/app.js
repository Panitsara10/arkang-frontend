
// // Spinner Loading
function jsapp_spinner_loading(id_html=false)
{
    if(id_html)
    {
        $('#'+id_html).html('<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div><div class="spinner-grow spinner-grow-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');
    }else{
        return false; //alert('ไม่รู้จะไปแสดงที่ไหน กรุณาใส่ ID ด้วย');
    }
    
}//END FUNCTION

function getCookie(cname) {
    var name = cname + "=";
    var ca = document.cookie.split(';');
    for(var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}


