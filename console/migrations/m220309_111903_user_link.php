<?php

use yii\db\Migration;

/**
 * Class m220309_111903_user_link
 */
class m220309_111903_user_link extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameColumn('{{%client_disputes}}','token_mail', 'link');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220309_111903_user_link cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220309_111903_user_link cannot be reverted.\n";

        return false;
    }
    */
}
