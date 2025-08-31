<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'fav_movie',
        'fav_actor'
    ];

    // HasFactory is used to create factory for model, it helps in generating fake data for testing purposes, factory files are stored in database/factories, factory here is StudentFactory.php

    // Eloquent ORM is used to interact with database, each model represents a table in database, here Student model represents students table in database.

    // $fillable property is used to specify which attributes are mass assignable, it helps in preventing mass assignment vulnerability.

    // Creating a model is necessary to interact with the corresponding table in the database using Eloquent ORM.

    // This is different from migration file which is used to create the table structure in the database.

    // Migration file is used to define the schema of the table, here students table is created with id, name, fav_movie, fav_actor and timestamps columns.

    // Both model and migration file are necessary to work with database in Laravel.

}
