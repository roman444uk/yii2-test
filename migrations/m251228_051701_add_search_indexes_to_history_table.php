<?php

use yii\db\Migration;

/**
 * Class m251228_051701_add_search_indexes_to_history_table
 */
class m251228_051701_add_search_indexes_to_history_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex(
            'idx_history_export_user_index',
            'history',
            ['user_id', 'ins_ts', 'id']
        );

        $this->createIndex(
            'idx_history_export_customer_index',
            'history',
            ['customer_id', 'ins_ts', 'id']
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx_history_export_user_index', 'history');
        $this->dropIndex('idx_history_export_customer_index', 'history');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251228_051701_add_search_indexes_to_history_table cannot be reverted.\n";

        return false;
    }
    */
}
