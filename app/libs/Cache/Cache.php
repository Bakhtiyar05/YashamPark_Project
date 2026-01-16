<?php
use phpFastCache\CacheManager;

require_once 'autoload.php';


$path=str_replace('app/libs/Cache/Cache.php', '', __FILE__);

CacheManager::setup(array(
    "path" => $path.'cache'
));


class Cache
{
    private static $instance=NULL;
    private static $memcache_instance=NULL;

    private function __construct() {}

    private function __clone() {}


    public static function Make($key, $value, $time=200, $life_time=false){
return $value;
        $InstanceCache=self::getConfig();
        $CachedString = $InstanceCache->getItem($key);

        if (is_null($CachedString->get())) {
            $zaman=($life_time) ? $life_time : 2592000;

            $CachedString->set($value)->expiresAfter($zaman);
            $InstanceCache->save($CachedString);
        }
    }

    public static function getCache($key){
 return null;

        $InstanceCache=self::getConfig();
        $CachedString = $InstanceCache->getItem($key);

        if(!is_null($CachedString->get())){
            return $CachedString->get();
        }

        return null;
    }

    public static function deleteCache($key){
        $InstanceCache=self::getConfig();
        $InstanceCache->deleteItem($key);
    }

    public static function deleteItems($keys=[], $lang_opt=false){
        $new_keys=array();
        if($lang_opt){
            foreach ($keys as $key){
                $new_keys[]=$key.'_1';
                $new_keys[]=$key.'_2';
            }
        }

        $InstanceCache=self::getConfig();

        $cache_keys=(!empty($new_keys)) ? $new_keys : $keys;
        $InstanceCache->deleteItems($cache_keys);
    }


    private static function getConfig()
    {
        if(is_null(self::$instance)){
            self::$instance = CacheManager::getInstance('files');
        }
        return self::$instance;
    }

}

?>

