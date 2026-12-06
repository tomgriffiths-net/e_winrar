<?php
/**
 * @deprecated Use e_rar, which works on Windows and Linux.
 * This stays so packages that depend on e_winrar keep working, every method passes through to e_rar.
 * Its install question comes from e_rar::init(), which runs first as a dependency.
 */
class e_winrar{
    public static function install():bool{
        return e_rar::install();
    }
    public static function path():string|false{
        return e_rar::path() ?? false;
    }
    public static function dirToRar(string $inDir, string $outRar):bool{
        return e_rar::create($inDir, $outRar);
    }
    public static function dirToRarCmd(string $inDir, string $outRar):string|false{
        return e_rar::createCmd($inDir, $outRar) ?? false;
    }
}