<?php

use yii\db\Migration;

/**
 * Class m210930_093806_edit_hide_vote_create_interest_table
 */
class m210930_093806_edit_hide_vote_create_interest_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // TODO ПРАВКА ТАБЛИЦЫ DISPUTE - добавим колонку video_id
        $this->addColumn('{{%dispute}}', 'video_id',
            $this->integer()->after('channel_id')
        );
        $this->createIndex(
            'dispute-video_id',
            '{{%dispute}}',
            'video_id'
        );


        // ПРАВКА ТАБЛИЦЫ HIDE
        $this->dropIndex('dispute_id-client_hide_dispute', '{{%client_hide_dispute}}');
        $this->dropColumn('{{%client_hide_dispute}}', 'dispute_id');


        $this->addColumn('{{%client_hide_dispute}}', 'channel_id',
            $this->integer()->after('client_email')
        );
        $this->addColumn('{{%client_hide_dispute}}', 'video_id',
            $this->integer()->after('channel_id')
        );

        $this->addColumn('{{%client_hide_dispute}}', 'category_id',
            $this->integer()->after('video_id')
        );

        $this->createIndex(
            'client_hide_dispute-channel_id',
            '{{%client_hide_dispute}}',
            'channel_id'
        );

        $this->createIndex(
            'client_hide_dispute-video_id',
            '{{%client_hide_dispute}}',
            'video_id'
        );

        // TODO создание таблицы - где отмечаем что пользователь выбрает
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%client_interest_dispute}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer(),
            'channel_id' => $this->integer(),
            'video_id' => $this->integer(),
            'category_id' => $this->integer(),
            'count' => $this->integer()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex(
            'client_interest_dispute-client_id',
            '{{%client_interest_dispute}}',
            'client_id'
        );
        $this->createIndex(
            'client_interest_dispute-channel_id',
            '{{%client_interest_dispute}}',
            'channel_id'
        );
        $this->createIndex(
            'client_interest_dispute-video_id',
            '{{%client_interest_dispute}}',
            'video_id'
        );

        $this->createIndex(
            'client_interest_dispute-category_id',
            '{{%client_interest_dispute}}',
            'category_id'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210930_093806_edit_hide_vote_create_interest_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210930_093806_edit_hide_vote_create_interest_table cannot be reverted.\n";

        return false;
    }
    */
}
