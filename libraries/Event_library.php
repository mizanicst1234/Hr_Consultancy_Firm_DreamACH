<?php
class Event{
   public static function delete($config){
        $config["route"]=isset($config["route"])?$config["route"]:"#";
        $config["method"]=isset($config["method"])?$config["method"]:"post";
        $config["class"]=isset($config["class"])?$config["class"]:"";
        
        $html="<form action='{$config["route"]}' method='post' style='flex:0 1 0;margin-right:5px'>";
        $html.="<input type='hidden' name='_method' value='{$config["method"]}' />";
        $html.="<input type='hidden' name='_token' value='".csrf_token()."' />";
        $html.="<input type='submit' class='{$config["class"]}' name='{$config["name"]}' value='{$config["value"]}' />";
        $html.="</form>";
        return $html;
      }

      public static function button($config){
       
        $config["route"]=isset($config["route"])?$config["route"]:"#";
        $config["method"]=isset($config["method"])?$config["method"]:"post";
        $config["class"]=isset($config["class"])?$config["class"]:"";
        
        $html="<a href='{$config["route"]}' class='{$config["class"]}'>";      
        $html.=$config["value"];
        $html.="</a>";
        return $html;
      }
}

?>