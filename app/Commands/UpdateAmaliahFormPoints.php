<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class UpdateAmaliahFormPoints extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'App';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'update:amaliah-form-points';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Update points for amaliah form elements';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'update:amaliah-form-points';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        $db = \Config\Database::connect();
        
        // Update points for 5 daily prayers
        $db->table('amaliah_form_elements')
           ->whereIn('id', [1, 2, 3, 4, 5])
           ->set('points', 10)
           ->update();
        
        // Update points for sunnah prayers
        $db->table('amaliah_form_elements')
           ->whereIn('id', [6, 7, 8, 9, 10])
           ->set('points', 5)
           ->update();
        
        // Update points for other activities (will add more elements later)
        $db->table('amaliah_form_elements')
           ->whereIn('id', [11, 12, 13, 14, 15, 16, 17, 18, 19, 20])
           ->set('points', 3)
           ->update();
        
        CLI::write('Points updated successfully!', 'green');
    }
}
