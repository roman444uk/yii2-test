<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%history_event}}`.
 */
class m251226_153840_create_history_event_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%history}}', 'object_payload', $this->json()->defaultValue('{}')->after('object'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%history}}', 'object_payload');
    }
}
