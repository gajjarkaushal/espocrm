<?php

use Espo\Core\Container;
use Espo\Core\InjectableFactory;
use Espo\Core\Utils\Config;
use Espo\Core\Utils\Config\ConfigWriter;

class AfterUninstall
{
    public function run(Container $container): void
    {
        $list = array_values((array) $container->getByClass(Config::class)->get('tabList', []));

        $list = array_values(array_filter($list, fn ($item) => $item !== 'NetworkPartner'));

        $writer = $container->getByClass(InjectableFactory::class)->create(ConfigWriter::class);
        $writer->set('tabList', $list);
        $writer->save();
    }
}
