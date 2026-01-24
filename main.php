<?php
class e_winrar{
    public static function init(){
        if(self::path() === false){
            echo "Would you like to install WinRAR? It may be required for certain functionalities. You require admin to install it.\n";
            if(user_input::yesNo()){
                self::install();
            }
        }
    }
    public static function install(){
        if(!is_file("C:/Program Files/WinRAR/Rar.exe") && is_admin::check()){
            downloader::downloadFile("https://www.win-rar.com/fileadmin/winrar-versions/winrar/winrar-x64-713.exe","C:/Program Files/WinRAR/installer-winrar-x64-713.exe");
            mklog(1,'Instlling WinRAR');
            exec("\"C:\\Program Files\\WinRAR\\installer-winrar-x64-713.exe\" /s");
        }
        else{
            mklog(2,'Unable to install WinRAR');
        }
    }
    public static function path():string|bool{
        $path = "C:\\Program Files\\WinRAR\\rar.exe";
        if(is_file($path)){
            return $path;
        }
        return false;
    }
    public static function dirToRar(string $inDir, string $outRar):bool{
        $cmd = self::dirToRarCmd($inDir, $outRar);
        if(!is_string($cmd)){
            return false;
        }
        
        mklog(1,'Creating rar of ' . $inDir);
        return cmd::run($cmd);
    }
    public static function dirToRarCmd(string $inDir, string $outRar):string|false{
        $path = self::path();
        if(!is_string($path)){
            mklog(2,'WinRAR is not installed');
            return false;
        }
        
        return '"' . $path . '" a -ep1 -r "' . $outRar . '" "' . $inDir . '"';
    }
}