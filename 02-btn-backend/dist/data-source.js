import "reflect-metadata";
import { DataSource } from "typeorm";
import { Product } from "./entities/product.entity.js";
import { Order } from "./entities/order.entity.js";
export const AppDataSource = new DataSource({
    type: "mysql",
    host: "localhost",
    port: 3306,
    username: "root",
    password: "",
    database: "test_btn_backend",
    synchronize: true,
    logging: true,
    entities: [Product, Order],
});
//# sourceMappingURL=data-source.js.map