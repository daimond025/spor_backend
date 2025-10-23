<?php

use yii\db\Migration;

/**
 * Class m210927_111325_edit_column_compare_add_column
 */
class m210927_111325_edit_column_compare_add_column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%dispute}}', 'compare');


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210927_111325_edit_column_compare_add_column cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210927_111325_edit_column_compare_add_column cannot be reverted.\n";

        return false;
    }
    */
}
