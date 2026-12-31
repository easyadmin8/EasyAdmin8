<?php

namespace app;

use think\helper\Str;

class Request extends \think\Request
{

    public function controller(bool $convert = false, bool $base = false): string
    {
        $name  = trim(str_replace('\\', '/', $this->controller ?: ''), '/');
        $layer = trim(str_replace('\\', '/', $this->layer ?: ''), '/');

        if ($name !== '') {
            if (str_contains($name, '.') || str_contains($name, '/')) {
                $segments = preg_split('/[.\/]+/', $name) ?: [];
            } else {
                $segments = [];
                // Callback 路由时 layer 是应用名，不是控制器目录
                if ($layer !== '' && $layer !== app('http')->getName()) {
                    $segments = explode('/', $layer);
                }
                $segments[] = $name;
            }

            $segments[] = Str::studly((string)array_pop($segments));
            $name       = implode('.', $segments);
        }

        if ($base) {
            $name = basename(str_replace('.', '/', $name));
        }

        return $convert ? strtolower($name) : $name;
    }

}
