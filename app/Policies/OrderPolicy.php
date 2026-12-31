<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;
use App\Models\Order;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function before(Customer $customer)
    {
        if($customer->isAdmin()){
            return true;
        }

        return null;
    }
    public function viewAny(Customer $customer): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Customer $customer, Order $Order): bool
    {
        if($customer->id === $Order->customer_id){
            return true;
        };

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Customer $customer): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Customer $customer, Order $Order): bool
    {
         if($customer->id === $Order->customer_id){
            return true;
        };

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Customer $customer, Order $Order): bool
    {
         if($customer->id === $Order->customer_id){
            return true;
        };

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Customer $customer, Order $Order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Customer $customer, Order $Order): bool
    {
        return false;
    }

    public function pay(Customer $customer , Order $order):bool
    {
        return $customer->id == $order->customer_id;
    }
}
