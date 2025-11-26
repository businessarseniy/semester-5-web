<?php
function getRedis(){
    static $redis = null;
    if ($redis == null){
        $redis = new Redis();
        $redis->connect("redis", 6379);
    }
    return $redis;
}
?>