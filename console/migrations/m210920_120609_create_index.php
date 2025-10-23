<?php

use yii\db\Migration;

/**
 * Class m210920_120609_create_index
 */
class m210920_120609_create_index extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->createIndex(
            'client_vote_dispute-channel_id',
            '{{%client_vote_dispute}}',
            'channel_id'
        );


        $this->createIndex(
            'client_vote_dispute-client_id',
            '{{%client_vote_dispute}}',
            'client_id'
        );
        $this->createIndex(
            'client_vote_dispute-dispute_id',
            '{{%client_vote_dispute}}',
            'dispute_id'
        );

        $this->createIndex(
            'dispute-dispute_id',
            '{{%dispute}}',
            'dispute_id'
        );


        $this->addForeignKey(
            'fk-client_vote_dispute__chanel-channel_id',
            '{{%client_vote_dispute}}',
            'channel_id',
            '{{%chanel}}',
            'channel_id',
            'NO ACTION',
            'NO ACTION'
        );

        $this->addForeignKey(
            'fk-client_vote_dispute__client_disputes-client_id',
            '{{%client_vote_dispute}}',
            'client_id',
            '{{%client_disputes}}',
            'id',
            'NO ACTION',
            'NO ACTION'
        );

        $this->addForeignKey(
            'fk-client_hide_dispute__client_disputes-client_id',
            '{{%client_hide_dispute}}',
            'client_id',
            '{{%client_disputes}}',
            'id',
            'NO ACTION',
            'NO ACTION'
        );



    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210920_120609_create_index cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210920_120609_create_index cannot be reverted.\n";

        return false;
    }
    */
}
