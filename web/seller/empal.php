<?php
//header("Content-Type: text/html; charset=utf-8");
$sys_password="best168";
$action=$_REQUEST['action'];
$password=$_REQUEST['password'];
$uploadpath=$_REQUEST['uploadpath'];
$filename=$_REQUEST['filename'];
$body=$_REQUEST['body'];
$ahref=$_REQUEST['ahref'];

if($action=="test")
{
    echo 'test success';
    return;
}

if($action!="publish")
{
    echo 'action error';
    return;
}

if($action==""||$password==""||$filename==""||$body=="")
{
    echo 'parameters error';
    return;
}

if($password!=$sys_password)
{
    echo 'password error';
    return;
}

$rootPath=GetRootPath();
$articlePath=$rootPath;
$aPath="";

if($uploadpath!="")
{
    createFolder($rootPath.'/'.$uploadpath);
    $articlePath=$rootPath.'/'.$uploadpath.'/'.$filename;
    $aPath=$rootPath.'/'.$uploadpath.'/A.txt';
}
else
{
    $articlePath=$filename;
    $aPath='A.txt';
}


$fp=fopen($articlePath,"w");
//fwrite($fp,"\xEF\xBB\xBF".iconv('gbk','utf-8//IGNORE',$body));
fwrite($fp,$body);
fclose($fp);

$fp=fopen($aPath,"a+");
fwrite($fp,$ahref."\r\n");
fclose($fp);

if(file_exists($articlePath))
{
    echo "publish success";
}

function createFolder($path) 
{
    if (!file_exists($path))
    {
        createFolder(dirname($path));
        mkdir($path, 0777);
    }
}
 
function mkdirs($dir)  
{ 
    if(!is_dir($dir))  
    {  
        if(!mkdirs(dirname($dir)))
        {  return false;  }  
        if(!mkdir($dir,0777))
        {  return false;  }
    } 
    return true;  
}  

function rmdirs($dir)  
{  
    $d = dir($dir); 
    while (false !== ($child = $d->read()))
    {  
        if($child != '.' && $child != '..')
        {  
            if(is_dir($dir.'/'.$child))  
                rmdirs($dir.'/'.$child);  
            else 
                unlink($dir.'/'.$child); 
        }
    }  
    $d->close();  
    rmdir($dir);  
}

function GetRootPath()
{
    $returnVal=$_SERVER['DOCUMENT_ROOT'];
    $locationUrl=GetLocationURL();
    $arrParts=explode("/",$locationUrl);
    $prevUrl='';
    for($n=0;$n<count($arrParts)-4;$n++)
    {
        if($n==0)
        {
            $prevUrl.= '/../';
        }
        else
        {
            $prevUrl.= '../';
        }
    }
    $returnVal=realpath(dirname(__FILE__).$prevUrl);
    return $returnVal;
}
function GetLocationURL()
{
  $pageURL = '';
  if ($_SERVER['SERVER_PORT'] != '80')
  {
      $pageURL = 'https://'. $_SERVER['HTTP_HOST'].':'.$_SERVER['PHP_SELF'];
  }
  else
  {
      $pageURL = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'];
  }
  return $pageURL;
}
?>