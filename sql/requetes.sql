
#1 La liste des plantes avec le nom de leur catégorie, triée par nom.
SELECT 
    plante.nom,categories.name_ 
FROM plante 
INNER JOIN 
    categories ON categories.id=plante.category_id;

#2Les plantes en stock critique (stock inférieur ou égal au seuil).

SELECT * FROM plante 
WHERE stock > 10;

#3Le nombre de plantes par catégorie, catégories vides comprises.
SELECT 
    c.name_ AS nameCategory ,COUNT(p.nom) as nbrPl  
FROM categories as c
left JOIN plante as p 
ON c.id = p.category_id
group by c.name_;

#Les plantes jamais commandées.

SELECT * FROM plante
WHERE id NOT IN (SELECT id_plante FROM ligne_commande);

#Les clients qui nont jamais commandé.


select c.* from client c
left join commande co 
on c.id != co.client_id 
where co.id_commande is null;