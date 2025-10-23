<?php

use yii\db\Migration;

/**
 * Class m211118_103034_client_dispute__push_tempName
 */
class m211118_103034_client_dispute__push_tempName extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // колонка пока лкиент гость
        $this->addColumn('{{%client_disputes}}', 'reserve_email',
            $this->string()->defaultValue('')->after('email')
        );

        // токен для push
        $this->addColumn('{{%client_disputes}}', 'token_push',
            $this->string(300)->defaultValue('')->after('avatar')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211118_103034_client_dispute__push_tempName cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211118_103034_client_dispute__push_tempName cannot be reverted.\n";

        return false;
    }
    */
}
