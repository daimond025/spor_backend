<?php

use yii\db\Migration;

/**
 * Class m210930_113733_tbl_chanel__video_col
 */
class m210930_113733_tbl_chanel__video_col extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%chanel}}', 'video_id',
            $this->integer()->after('video')
        );
        $this->createIndex(
            'chanel-video_id',
            '{{%chanel}}',
            'video_id'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210930_113733_tbl_chanel__video_col cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210930_113733_tbl_chanel__video_col cannot be reverted.\n";

        return false;
    }
    */
}
