

function setCookie(cname, cvalue, exdays) {
    var d = new Date();
    d.setTime(d.getTime() + (exdays*24*60*60*1000));
    var expires = "expires="+d.toUTCString();
    document.cookie = cname + "=" + cvalue + "; " + expires;  
}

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


function show()
{
alert(getCookie('totsal'));
alert(getCookie('prodno'));
}


function attempd(a)
{

//alert(document.getElementById('atmq').value);

document.getElementById('totsal').value =parseInt(document.getElementById('totsal').value) +parseInt(a) ; 
document.getElementById('prodno').value =parseInt(document.getElementById('prodno').value) +1 ; 
document.getElementById('totno').value =parseInt(document.getElementById('totno').value) +1 ; 


v1=document.getElementById('totsal').value;
v2=document.getElementById('prodno').value;
v3=document.getElementById('totno').value;

//alert(v2);

//x=v1;
days = 1; // -ve for deleting it.  
var date = new Date();  
date.setTime(date.getTime ()+(days*24*60*60*1));   
var expires = "; expires="+date.toGMTString()+"; path=/";  

//alert(date.getTime ());
//document.cookie = 'totsal='+ v1 + expires; 
//document.cookie = 'prodno='+ v2 + expires; 

document.cookie = 'totsal='+ v1 ; 
document.cookie = 'prodno='+ v2 ; 
document.cookie = 'totno='+ v3 ; 


//alert(v1);

}

function hint(i,j,k,c)
{
//alert(i);
document.getElementById('avid').value = i;
document.getElementById('arate').value = j;
document.getElementById('adisp').value = k;
document.getElementById('atot').value =  j+k;
document.getElementById('acod').value = c;
//alert(c);
}


function showhint(x,z)
{

n=document.getElementById('totno').value;
n=parseInt(n)+1;

y=document.getElementById('arate').value;
d=document.getElementById('adisp').value;
t=document.getElementById('atot').value;
vi=document.getElementById('avid').value;

rem=document.getElementById('premark').value;
cd=document.getElementById('acod').value;



days = 1; // -ve for deleting it.  
var date = new Date();  
date.setTime(date.getTime ()+(days*24*60*60*1));   
var expires = "; expires="+date.toGMTString();  


document.cookie = 'prodid'+n+'='+x ; 
document.cookie = 'prodnam'+n+'='+z ; 

document.cookie = 'prodrat'+n+'='+y ; 
document.cookie = 'proddis'+n+'='+d ; 
document.cookie = 'prodvid'+n+'='+vi ; 

document.cookie = 'prodrem'+n+'='+rem ; 
document.cookie = 'prodcd'+n+'='+cd ; 


//alert(z);

attempd(parseInt(t)); 

}




function showhint1(x,y,d,t,z,vi,cd)
{

n=document.getElementById('totno').value;
n=parseInt(n)+1;

//y=document.getElementById('arate').value;
//d=document.getElementById('adisp').value;
//t=document.getElementById('atot').value;
//vi=document.getElementById('avid').value;


days = 1; // -ve for deleting it.  
var date = new Date();  
date.setTime(date.getTime ()+(days*24*60*60*1));   
var expires = "; expires="+date.toGMTString();  


document.cookie = 'prodid'+n+'='+x ; 
document.cookie = 'prodnam'+n+'='+z ; 

document.cookie = 'prodrat'+n+'='+y ; 
document.cookie = 'proddis'+n+'='+d ; 
document.cookie = 'prodvid'+n+'='+vi ; 

rem='-';
//cd='-';
document.cookie = 'prodrem'+n+'='+rem ; 
document.cookie = 'prodcd'+n+'='+cd ; 

//alert(z);

attempd(parseInt(t)); 

}



function closetr(x)
{
	n='tr'+x;
	
	$('#'+n).fadeOut('slow', function(c){ 	$('#'+n).remove(); 		});


	// ===========change total value and no of item=================
	 
	 a=parseInt(getCookie('prodrat'+x))+parseInt(getCookie('proddis'+x));
	 b=0;
	 if (getCookie('prodcd'+x)=="Yes") b=a;
	 
	document.getElementById('totsal').value =parseInt(document.getElementById('totsal').value) - parseInt(a) ; 
	document.getElementById('tcod').value =parseInt(document.getElementById('tcod').value) - parseInt(b) ; 
	
	document.getElementById('prodno').value =parseInt(document.getElementById('prodno').value) -1 ; 

	document.cookie = 'totsal='+  parseInt(document.getElementById('totsal').value) ; 
	document.cookie = 'prodno='+  parseInt(document.getElementById('prodno').value) ; 


document.getElementById('tota').value =document.getElementById('totsal').value ;
	//================Remove cookie==================================
	days = -2; // -ve for deleting it.  
	var date = new Date();  
	date.setTime(date.getTime ()+(days*24*60*60*1));   
	var expires = "; expires="+date.toGMTString();  
																	
	document.cookie = 'prodid'+x+'='+'-1'  ; 
	document.cookie = 'prodrat'+x+'='+'0' ; 
	document.cookie = 'proddis'+x+'='+'0' ; 
	document.cookie = 'prodnam'+x+'='+'-' ;
	document.cookie = 'prodvid'+x+'='+'0' ;
	document.cookie = 'prodrem'+x+'='+'-' ;
	document.cookie = 'prodcd'+x+'='+'-' ;


	
	//====================================================================
 																
//alert(x);																

}



function emptycart()
{
	v1=document.getElementById('totsal').value;
	v2=document.getElementById('prodno').value;
	v3=document.getElementById('totno').value;

	// ===========change total value and no of item=================
	 
	 
	document.getElementById('totsal').value =0 ; 
	document.getElementById('prodno').value =0 ; 
	document.getElementById('totno').value =0 ; 

	document.cookie = 'totsal=0' ; 
	document.cookie = 'prodno=0' ; 
	document.cookie = 'totno=0' ; 


	//================Remove cookie==================================
	days = -3; // -ve for deleting it.  
	var date = new Date();  
	date.setTime(date.getTime ()+(days*24*60*60*1));   
	var expires = "; expires="+date.toGMTString();  
	
	x=1;
	while (x<=v3)
	{																
	document.cookie = 'prodid'+x+'='+''  + expires; 
	document.cookie = 'prodrat'+x+'='+'' + expires; 
	document.cookie = 'proddis'+x+'='+'' + expires; 
	document.cookie = 'prodnam'+x+'='+'' + expires;
	document.cookie = 'prodvid'+x+'='+''  + expires;
	document.cookie = 'prodrem'+x+'='+''  + expires;
	document.cookie = 'prodcd'+x+'='+''  + expires;
	
	
	x=x+1;
	}
	//====================================================================
 																

}