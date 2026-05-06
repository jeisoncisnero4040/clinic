<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Kafka\EventHandlerRegistry;
use App\Kafka\KafkaConsumerService;
use App\Kafka\Config\TopicsConfig;
use App\Kafka\KafkaProducer;

class KafkaConsumeCommand extends Command
{
    protected $signature = 'kafka:consume';
    protected $description = 'Consume Kafka topics';

    public function handle()
    {

        $handlers = [
            app(\App\Kafka\Strategies\AuditEventHandler::class)

        ];
        $registry = new EventHandlerRegistry($handlers);
        $producer = new KafkaProducer();
        $consumer = new KafkaConsumerService($registry, $producer);
        $consumer->subscribe(TopicsConfig::ALLOWED_TOPICS);

        $consumer->consume();

    }
}