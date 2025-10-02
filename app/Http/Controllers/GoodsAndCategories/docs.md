# Category and Goods Documentations

This Controllers are integrated with Model and Migrations.

## Models

1. App\Models\Category.php
2. App\Models\Goods.php

## Migrations

1. database\migrations\2025_10_01_043512_create_categories_table.php
2. database\migrations\2025_10_01_044131_create_goods_table.php

## Route Lists

### Categories

> ## Index
>
> **URL**: _/category_
>
> **Params** : -
>
> **Body** : -

> ## Read
>
> **URL**: _/category?id={id}_
>
> **Params** : id
>
> **Body** : -

> ## Add
>
> **URL**: _/category/add_
>
> **Params** : -
>
> **Body** :
>
> -   name = string 255
> -   description = string 255

> ## Edit
>
> **URL**: _/category/edit?id={id}_
>
> **Params** : id
>
> **Body** :
>
> -   name = string 255
> -   description = string 255

> ## Delete
>
> **URL**: _/category/delete?id={id}_
>
> **Params** : id
>
> **Body** : -

### Goods

> ## Index
>
> **URL**: _/goods_
>
> **Params** : -
>
> **Body** : -

> ## Read
>
> **URL**: _/goods?id={id}_
>
> **Params** : id
>
> **Body** : -

> ## Add
>
> **Must use input form data**
>
> **URL**: _/goods/add_
>
> **Params** : -
>
> **Body** :
>
> -   _name_ = string 255
> -   _description_ = string 255
> -   _price_ = numeric 10,2
> -   _stock_ = integer
> -   _sku_ = string 255
> -   _image_url_ = text
> -   _is_active_ = boolean (default: true)

> ## Edit
>
> **Must use input form data**
>
> **URL**: _/goods/edit?id={id}_
>
> **Params** : id
>
> **Body** :
>
> -   _name_ = string 255
> -   _description_ = string 255
> -   _price_ = numeric 10,2
> -   _stock_ = integer
> -   _sku_ = string 255
> -   _image_url_ = text
> -   _is_active_ = boolean (default: true)

> ## Delete
>
> **URL**: _/goods/delete?id={id}_
>
> **Params** : id
>
> **Body** : -
