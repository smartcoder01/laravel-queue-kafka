<?php

namespace Smartcoder01\Queue\Kafka;

use Illuminate\Container\Container;
use Illuminate\Queue\Connectors\ConnectorInterface;
use RdKafka\Conf;

class KafkaConnector implements ConnectorInterface
{
    public function __construct(private Container $container)
    {
    }

    public function connect(array $config)
    {
        $producerConf = new Conf();
        $producerConf->set('metadata.broker.list', $config['broker_list']);

        foreach ((array) ($config['default_configuration'] ?? []) as $key => $value) {
            if ($key === 'enable.auto.commit') {
                continue;
            }

            $producerConf->set((string) $key, (string) $value);
        }

        $producer = $this->container->makeWith(
            'queue.kafka.producer',
            ['conf' => $producerConf]
        );

        $consumerConf = new Conf();
        $consumerConf->set('metadata.broker.list', $config['broker_list']);
        $consumerConf->set('group.id', $config['group_id']);
        $consumerConf->set('auto.offset.reset', $config['auto_offset_reset'] ?? 'earliest');
        $consumerConf->set(
            'enable.auto.commit',
            (string) ($config['default_configuration']['enable.auto.commit'] ?? 'true')
        );

        foreach ((array) ($config['consumer_configuration'] ?? []) as $key => $value) {
            $consumerConf->set((string) $key, (string) $value);
        }

        $consumer = $this->container->makeWith(
            'queue.kafka.consumer',
            ['conf' => $consumerConf]
        );

        return new KafkaQueue(
            $producer,
            $consumer,
            $config['queue'] ?? 'default'
        );
    }
}
