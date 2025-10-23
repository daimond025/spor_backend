<?php

use yii\db\Migration;

/**
 * Class m210920_130732_voteDispute_type_id
 */
class m210920_130732_voteDispute_type_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'fk-client_vote_dispute__type_dispute-type_id',
            '{{%client_vote_dispute}}',
            'type_id',
            '{{%type_dispute}}',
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
        echo "m210920_130732_voteDispute_type_id cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210920_130732_voteDispute_type_id cannot be reverted.\n";

        return false;
    }
    */
}
