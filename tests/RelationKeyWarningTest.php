<?php

namespace BeyondCode\ErdGenerator\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\Test;

class RelationKeyWarningTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $schema = $this->app['db']->connection()->getSchemaBuilder();

        $schema->create('email_messages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('subject');
        });

        $schema->create('email_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('email_message_id');
            $table->string('filename');
        });

        $this->app['config']->set('erd-generator.directories', [__DIR__ . '/ModelsWithMissingKey']);
    }

    #[Test]
    public function itWarnsWhenARelationKeyIsNotAColumnOfTheTable()
    {
        Artisan::call('generate:erd', [
            '--format' => 'text'
        ]);

        $this->assertStringContainsString(
            'EmailAttachment::message() (BelongsTo) uses key "message_id", '
            . 'which is not a column of table "email_attachments".',
            Artisan::output()
        );
    }

    #[Test]
    public function itDoesNotWarnWhenRelationKeysAreColumnsOfTheTable()
    {
        Artisan::call('generate:erd', [
            '--format' => 'text'
        ]);

        $output = Artisan::output();

        $this->assertStringNotContainsString('EmailAttachment::emailMessage()', $output);
        $this->assertStringNotContainsString('EmailMessage::attachments()', $output);
    }

    #[Test]
    public function itDoesNotCheckRelationKeysWithoutTheDbSchema()
    {
        $this->app['config']->set('erd-generator.use_db_schema', false);

        Artisan::call('generate:erd', [
            '--format' => 'text'
        ]);

        $this->assertStringNotContainsString('which is not a column of table', Artisan::output());
    }
}
