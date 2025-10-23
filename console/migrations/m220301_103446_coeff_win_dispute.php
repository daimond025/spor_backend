<?php

use yii\db\Migration;

/**
 * Class m220301_103446_coeff_win_dispute
 */
class m220301_103446_coeff_win_dispute extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client_vote_dispute}}', 'rate_win',
            $this->float()->defaultValue(2.0)->after('coins')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220301_103446_coeff_win_dispute cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220301_103446_coeff_win_dispute cannot be reverted.\n";

        return false;
    }
    */
}
