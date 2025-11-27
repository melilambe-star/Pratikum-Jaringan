<?php
namespace Src\Controllers;
class VersionController extends BaseController
{
    public function show()
    {
        $data = [
            'version' => '1.0.0',
            'time' => date('Y-m-d H:i:s')
        ];
        $this->ok($data);
    }
}
