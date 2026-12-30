<?php

use Espo\Core\Container;
use Espo\Core\InjectableFactory;
use Espo\Core\Utils\Config;
use Espo\Core\Utils\Config\ConfigWriter;

class AfterInstall
{
    public function run(Container $container): void
    {
        $list = array_values((array) $container->getByClass(Config::class)->get('tabList', []));

        if (in_array('NetworkPartner', $list, true)) {
            return;
        }

        // Next to Leads when that tab exists, otherwise first.
        $position = array_search('Lead', $list, true);

        array_splice($list, $position === false ? 0 : $position + 1, 0, ['NetworkPartner']);

        $writer = $container->getByClass(InjectableFactory::class)->create(ConfigWriter::class);
        $writer->set('tabList', $list);
        $writer->save();
    }
}
