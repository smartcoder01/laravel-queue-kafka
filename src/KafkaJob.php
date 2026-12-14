<?php

namespace Smartcoder01\Queue\Kafka;

use Illuminate\Container\Container;
use Illuminate\Contracts\Queue\Job as JobContract;
use Illuminate\Queue\Jobs\Job;
use RdKafka\Message;

class KafkaJob extends Job implements JobContract
{
    protected KafkaQueue $connection;
    protected string $queueName;
    protected Message $message;

    public function __construct(Container $container, KafkaQueue $queue, Message $message, string $queueName)
    {
        $this->container = $container;
        $this->connection = $queue;
        $this->queue = $queueName;
        $this->queueName = $queueName;
        $this->message = $message;
    }

    public function fire()
    {
        $payload = $this->payload();

        if (isset($payload['job'])) {
            [$class, $method] = \Illuminate\Queue\Jobs\JobName::parse($payload['job']);
            ($this->instance = $this->resolve($class))->{$method}($this, $payload['data']);
        }
    }

    public function getJobId()
    {
        return $this->message->key;
    }

    public function getRawBody()
    {
        return $this->message->payload;
    }

    public function delete()
    {
        parent::delete();
        $this->connection->getConsumer()->commitAsync($this->message);
    }

    public function release($delay = 0)
    {
        parent::release($delay);
        $this->delete();

        $body = $this->payload();
        $data = $body['data'] ?? [];
        $job = $body['data']['command'] ?? $this->getName();

        if ($delay > 0) {
            $this->connection->later($delay, $job, $data, $this->getQueue());
        } else {
            $this->connection->push($job, $data, $this->getQueue());
        }
    }

    public function attempts()
    {
        return 1;
    }

    public function getQueue()
    {
        return $this->queueName;
    }
}
