<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'code',
        'account_id',
        'address_id',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, "account_id");
    }

    public function address()
    {
        return $this->belongsTo(Address::class, "address_id");
    }

    public function enterprise_settings()
    {
        return $this->hasOne(EnterpriseSettings::class, "customer_id");
    }

    public function orderTypeSettings()
    {
        return $this->hasMany(OrderTypeSettings::class, "customer_id");
    }

    /**
     * Generate unique code for customer
     *
     * @param int $offset
     * @return \Exception
     */
    public function generateCode(int $offset = 0)
    {
        $str = preg_replace('/[^a-zA-Z\d]+/', '', $this->name);
        $code = [];
        $code[] = $str[0];

        $middle = round(strlen($str) / 2) + $offset;
        if ($middle >= strlen($str)) {
            throw new \Exception("Customer code can't be generated");
        }
        $code[] = substr($str, $middle, 1);
        $code[] = substr($str, -1);
        $code = strtoupper(implode('', $code));

        $duplicate = Customer::query()->where('code', $code)->first();
        if ($duplicate) {
            $offset++;
            return $this->generateCode($offset);
        }

        $this->code = $code;
    }
}
