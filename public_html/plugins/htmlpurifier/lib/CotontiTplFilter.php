<?php
	
// plugins/htmlpurifier/lib/CotontiTplFilter.php


defined('COT_CODE') or die('Wrong URL');

class CotontiTplFilter extends HTMLPurifier_Filter
{
    public $name = 'CotontiTplFilter';
    private $storage = [];

    public function preFilter($html, $config, $context)
    {
        $this->storage = [];
        $i = 0;

        // 0) Сырые блоки, внутри которых может быть произвольный текст:
        //    <pre>, <code>, <style>, <script> — вынимаем ЦЕЛИКОМ,
        //    чтобы Purifier не трогал ни вложенные теги, ни {…}, ни <!--…-->.
        $html = preg_replace_callback(
            '#<(pre|code|style|script)\b[^>]*>.*?</\1>#is',
            function ($m) use (&$i) {
                $key = 'COTONTITPLRAW' . $i . 'X';
                $this->storage[$key] = $m[0];
                $i++;
                return $key;
            },
            $html
        );

        // 1) HTML-комментарии (включая <!-- IF ... --> ... <!-- ENDIF -->)
        $html = preg_replace_callback('#<!--.*?-->#s', function ($m) use (&$i) {
            $key = 'COTONTITPLBLOCK' . $i . 'X';
            $this->storage[$key] = $m[0];
            $i++;
            return $key;
        }, $html);

        // 2) Все {…}-вставки Cotonti ({PHP|...}, {MAINTITLE} и т.п.)
        $html = preg_replace_callback('#\{[^{}]+\}#', function ($m) use (&$i) {
            $key = 'COTONTITPLVAR' . $i . 'X';
            $this->storage[$key] = $m[0];
            $i++;
            return $key;
        }, $html);

        return $html;
    }

    public function postFilter($html, $config, $context)
    {
        return strtr($html, $this->storage);
    }
}