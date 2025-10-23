<?php

use yii\db\Migration;

/**
 * Class m210929_090232_costimize_client_video
 */
class m210929_090232_costimize_client_video extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
// TODO
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

         // TODO словарь для категоризации видео из youtuba
        $this->createTable('{{%youtube_video_category}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer(),
            'group_id' => $this->integer(),
            'name' => $this->string()->notNull()
        ], $tableOptions);

        $this->createIndex(
            'youtube_video_category-category_id',
            '{{%youtube_video_category}}',
            'category_id'
        );


        $add = [
            1 => "Film & Animation",
            2 => "Autos & Vehicles",
            10 => "Music",
            15 => "Pets & Animals",
            17 => "Sports",
            18 => "Short Movies",
            19 => "Travel & Events",
            20 => "Gaming",
            21 => "Videoblogging",
            22 => "People & Blogs",
            23 => "Comedy",
            24 => "Entertainment",
            25 => "News & Politics",
            26 => "Howto & Style",
            27 => "Education",
            28 => "Science & Technology",
            29 => "Nonprofits & Activism",
            30 => "Movies",
            31 => "Anime/Animation",
            32 => "Action/Adventure",
            33 => "Classics",
            34 => "Comedy",
            35 => "Documentary",
            36 => "Drama",
            37 => "Family",
            38 => "Foreign",
            39 => "Horror",
            40 => "Sci-Fi/Fantasy",
            41 => "Thriller",
            42 => "Shorts",
            43 => "Shows",
            44 => "Trailers",
        ];
        foreach ($add as $key=> $type)
        {
            // шаблоны типы споров
            $this->insert('{{%youtube_video_category}}',[
                'category_id' => $key,
                'name' =>$type,
            ]);
        }


        // TODO стобец для категории видео
        $this->addColumn('{{%video}}', 'category_id',
            $this->integer()->defaultValue(32)->notNull()->after('publish_at'));

        // TODO стобец для категории видео
        $this->addColumn('{{%dispute}}', 'category_id',
            $this->integer()->defaultValue(32)->notNull()->after('duration'));

        // TODO стобец для категории таблица для голосования
        $this->addColumn('{{%client_vote_dispute}}', 'category_id',
            $this->integer()->defaultValue(32)->notNull()->after('duration'));

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210929_090232_costimize_client_video cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210929_090232_costimize_client_video cannot be reverted.\n";

        return false;
    }
    */
}
