<?php
class Branch extends Model
{
    protected static string $table = 'branches';
    protected static array $fillable = ['name', 'address', 'phone'];
}
