<?php

use yii\db\Migration;

/**
 * Class m210927_101203_edit_ttpe
 */
class m210927_101203_edit_ttpe extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%type_dispute}}', 'compare');

        $type_disput = ['comment', 'view', 'like', 'dislike'];
        foreach ($type_disput as $type)
        {
            // шаблоны типы споров
            $this->insert('{{%type_dispute}}',[
                'name' => $type,
                // длительность
                'text' => "Will there be more than {count} {type} in {minute} ?",

                'created_at' => time(),
                'updated_at' => time(),
            ]);

        }

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210927_101203_edit_ttpe cannot be reverted.\n";

//        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210927_101203_edit_ttpe cannot be reverted.\n";

        return false;
    }
    */
}
