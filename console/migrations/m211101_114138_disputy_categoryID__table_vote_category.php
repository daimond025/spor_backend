<?php

use yii\db\Migration;

/**
 * Class m211101_114138_disputy_categoryID__table_vote_category
 */
class m211101_114138_disputy_categoryID__table_vote_category extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // категория для диспутов + индекс для облегчения поиска
        $this->addColumn('{{%dispute}}', 'category_channel',
            $this->integer()->defaultValue(0)->after('category_id')
        );

        $this->createIndex(
            'dispute-category_channel',
            '{{%dispute}}',
            'category_channel'
        );

        // таблица для хранения предпочтений - она постоянно обновляется
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

//        таблица пользователей для запросов
        $this->createTable('{{%client_vote_category}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer()->notNull(),
            'top' => $this->integer()->defaultValue(0),
            'child' => $this->integer()->defaultValue(0),
            'interview' => $this->integer()->defaultValue(0),
            'auto' => $this->integer()->defaultValue(0),
            'show' => $this->integer()->defaultValue(0),
            'sport' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex(
            'client_vote_category-client_id',
            '{{%client_vote_category}}',
            'client_id'
        );



    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211101_114138_disputy_categoryID__table_vote_category cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211101_114138_disputy_categoryID__table_vote_category cannot be reverted.\n";

        return false;
    }
    */
}
