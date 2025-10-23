<?php

use yii\db\Migration;

/**
 * Class m210907_222136_google_password
 */
class m210907_222136_google_password extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user_google}}', 'password',
            $this->string()->defaultValue('')->after('user')
    );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210907_222136_google_password cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210907_222136_google_password cannot be reverted.\n";

        return false;
    }
    */
}
