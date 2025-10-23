<?php

use yii\db\Migration;

/**
 * Class m210922_094035_tbl_client_vote_dispute__index_video_duration
 */
class m210922_094035_tbl_client_vote_dispute__index_video_duration extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//         колонка duration
        $this->addColumn('{{%client_vote_dispute}}', 'duration',
            $this->integer()->defaultValue(0)->after('count_init'));

        // колонка video_id
        $this->addColumn('{{%client_vote_dispute}}', 'video_id',
            $this->integer()->defaultValue(0)->after('video'));

        $this->createIndex(
            'client_vote_dispute-video_id',
            '{{%client_vote_dispute}}',
            'video_id'
        );

        $this->createIndex(
            'client_vote_dispute-status',
            '{{%client_vote_dispute}}',
            'status'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210922_094035_tbl_client_vote_dispute__index_video_duration cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210922_094035_tbl_client_vote_dispute__index_video_duration cannot be reverted.\n";

        return false;
    }
    */
}
